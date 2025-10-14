<?php


namespace Vehica\Managers;


use Vehica\Core\Manager;
use Vehica\Model\Post\Car;
use Vehica\Model\Post\Field\GalleryField;
use Vehica\Model\Post\Field\Taxonomy\Taxonomy;
use Vehica\Model\Term\Term;
use WPSEO_Options;
use Yoast\WP\SEO\Values\Open_Graph\Images;

/**
 * Class YoastManager
 * @package Vehica\Managers
 */
class YoastManager extends Manager
{
    /**
     * Original value of is_post_type_archive before Yoast processing
     * @var bool|null
     */
    private $originalIsPostTypeArchive = null;

    public function boot()
    {
        add_action('admin_init', [$this, 'check']);

        add_filter('wpseo_sitemap_urlimages', [$this, 'images'], 10, 2);

        add_filter('wpseo_add_opengraph_images', [$this, 'carImages']);

        // Fix term detection for car archive pages with pretty URLs
        add_action('wp_head', [$this, 'fixYoastTermDetection'], 1);

        add_filter('wpseo_frontend_presentation', [$this, 'presentation']);
        
        add_filter('wpseo_title', [$this, 'title']);
        
        add_filter('wpseo_metadesc', [$this, 'description']);
        
        add_filter('wpseo_canonical', [$this, 'canonicalUrl'], 9999);

        add_action('wpseo_head', [$this, 'restoreQueryState']);
    }

    public function carImages(Images $object)
    {
        if (!is_singular(Car::POST_TYPE)) {
            return;
        }

        global $post;
        if (!$post || $post->post_type !== Car::POST_TYPE) {
            return;
        }

        $car = new Car($post);

        foreach (vehicaApp('gallery_fields') as $galleryField) {
            /* @var GalleryField $galleryField */
            foreach ($galleryField->getValue($car) as $imageId) {
                $object->add_image_by_id($imageId);
            }
        }
    }

    public function check()
    {
        if (!class_exists(WPSEO_Options::class)) {
            return;
        }

        WPSEO_Options::set('disable-author', 0);
    }

    /**
     * @param array $images
     * @param int $postId
     * @return array
     */
    public function images($images, $postId)
    {
        $post = get_post($postId);
        if (!$post || $post->post_type !== Car::POST_TYPE) {
            return $images;
        }

        $car = new Car($post);

        foreach (vehicaApp('gallery_fields') as $galleryField) {
            /* @var GalleryField $galleryField */
            foreach ($galleryField->getValue($car) as $imageId) {
                $image = wp_get_attachment_image_url($imageId, 'full');
                if ($image) {
                    $images[] = [
                        'src' => $image,
                    ];
                }
            }
        }

        return $images;
    }

    /**
     * Fix Yoast term detection for car archive pages with taxonomy filters
     */
    public function fixYoastTermDetection()
    {
        if (!class_exists(WPSEO_Options::class) || !$this->isCarArchiveWithTerms()) {
            return;
        }

        $primaryTerm = $this->getCurrentPrimaryTerm();
        if (!$primaryTerm) {
            return;
        }

        global $wp_query;
        // Save original value for later restoration
        $this->originalIsPostTypeArchive = $wp_query->is_post_type_archive;
        
        $wp_query->is_tax = true;
        $wp_query->is_post_type_archive = false;
        $wp_query->queried_object_id = $primaryTerm->getId();
        $wp_query->queried_object = $primaryTerm->model;
    }

    /**
     * Restore WordPress query state after Yoast processing
     */
    public function restoreQueryState()
    {
        if (!$this->isCarArchiveWithTerms()) {
            return;
        }

        global $wp_query;
        // Restore original value saved in fixYoastTermDetection()
        if ($this->originalIsPostTypeArchive !== null) {
            $wp_query->is_post_type_archive = $this->originalIsPostTypeArchive;
        } else {
            // Fallback to true if no original value was saved
            $wp_query->is_post_type_archive = true;
        }
    }

    /**
     * Override Yoast presentation for correct term metadata
     * 
     * @param mixed $presentation
     * @return mixed
     */
    public function presentation($presentation)
    {
        if (!$this->isCarArchiveWithTerms()) {
            return $presentation;
        }

        $primaryTerm = $this->getCurrentPrimaryTerm();
        if (!$primaryTerm) {
            return $presentation;
        }

        // Remove this filter to prevent recursion
        remove_filter('wpseo_frontend_presentation', [$this, 'presentation']);

        // Get Yoast meta for the primary term
        if (function_exists('YoastSEO')) {
            $meta = YoastSEO()->meta->for_term($primaryTerm->getId());
            return $meta->context->presentation;
        }

        return $presentation;
    }

    /**
     * Fix canonical URL for car archive pages with terms
     * 
     * @param string|null $canonical
     * @return string|false
     */
    public function canonicalUrl($canonical)
    {
        if (!$this->isCarArchiveWithTerms()) {
            return $canonical;
        }

        $primaryTerm = $this->getCurrentPrimaryTerm();
        if (!$primaryTerm) {
            return $canonical;
        }

        // Return the primary term's URL as canonical
        return $primaryTerm->getUrl();
    }

    /**
     * Check if we're on a car archive page with taxonomy filters
     * 
     * @return bool
     */
    private function isCarArchiveWithTerms()
    {
        global $wp_query;
        
        // Check query_vars instead of is_post_type_archive (which we modify)
        if (!isset($wp_query->query_vars['post_type']) || 
            $wp_query->query_vars['post_type'] !== Car::POST_TYPE) {
            return false;
        }

        // Check if any taxonomy filters are active
        foreach (vehicaApp('taxonomy_url') as $taxonomy) {
            /* @var Taxonomy $taxonomy */
            $value = get_query_var($taxonomy->getKey());
            if (!empty($value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the primary (most specific) term from the current URL
     * 
     * @return Term|null
     */
    private function getCurrentPrimaryTerm()
    {
        $terms = [];
        $taxonomies = vehicaApp('taxonomy_url');

        // Collect all active terms in order
        foreach ($taxonomies as $taxonomy) {
            /* @var Taxonomy $taxonomy */
            $value = get_query_var($taxonomy->getKey());
            if (!empty($value)) {
                $term = Term::getBySlug($value, $taxonomy->getKey());
                if ($term instanceof Term) {
                    $terms[] = $term;
                }
            }
        }

        // Return the last term (most specific)
        if (!empty($terms)) {
            return end($terms);
        }

        return null;
    }

    /**
     * Filter Yoast title for car archive pages with terms
     * 
     * @param string $title
     * @return string
     */
    public function title($title)
    {
        if (!$this->isCarArchiveWithTerms()) {
            return $title;
        }

        $primaryTerm = $this->getCurrentPrimaryTerm();
        if (!$primaryTerm) {
            return $title;
        }

        // Remove filter to prevent recursion
        remove_filter('wpseo_title', [$this, 'title']);
        
        // Get Yoast meta title for this term
        if (function_exists('YoastSEO')) {
            $meta = YoastSEO()->meta->for_term($primaryTerm->getId());
            if ($meta && $meta->title) {
                // Re-add filter before returning
                add_filter('wpseo_title', [$this, 'title']);
                return $meta->title;
            }
        }
        
        // Re-add filter for fallback logic
        add_filter('wpseo_title', [$this, 'title']);

        // Fallback - collect all active terms from URL for auto-generated title
        $terms = [];
        $taxonomies = vehicaApp('taxonomy_url');

        foreach ($taxonomies as $taxonomy) {
            /* @var Taxonomy $taxonomy */
            $value = get_query_var($taxonomy->getKey());
            if (!empty($value)) {
                $term = Term::getBySlug($value, $taxonomy->getKey());
                if ($term instanceof Term) {
                    $terms[] = $term;
                }
            }
        }
        
        // If no terms found, return original title
        if (empty($terms)) {
            return $title;
        }

        // Build full name by joining term names (e.g. "Audi A4")
        $termNames = array_map(function($term) {
            return $term->getName();
        }, $terms);
        
        return implode(' ', $termNames);
    }

    /**
     * Filter Yoast meta description for car archive pages with terms
     * 
     * @param string $description
     * @return string
     */
    public function description($description)
    {
        if (!$this->isCarArchiveWithTerms()) {
            return $description;
        }

        $primaryTerm = $this->getCurrentPrimaryTerm();
        if (!$primaryTerm) {
            return $description;
        }

        // Remove filter to prevent recursion
        remove_filter('wpseo_metadesc', [$this, 'description']);
        
        // Get Yoast meta description for this term
        if (function_exists('YoastSEO')) {
            $meta = YoastSEO()->meta->for_term($primaryTerm->getId());
            
            // Re-add filter
            add_filter('wpseo_metadesc', [$this, 'description']);
            
            if ($meta && $meta->description) {
                return $meta->description;
            }
        } else {
            // Re-add filter if Yoast doesn't exist
            add_filter('wpseo_metadesc', [$this, 'description']);
        }

        // Fallback - use term's native description
        $termDescription = $primaryTerm->getDescription();
        if (!empty($termDescription)) {
            return $termDescription;
        }

        return $description;
    }

}