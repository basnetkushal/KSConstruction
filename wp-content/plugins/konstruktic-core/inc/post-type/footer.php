<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class OSF_Custom_Post_Type_Footer
 */
class OSF_Custom_Post_Type_Footer extends OSF_Custom_Post_Type_Abstract
{

    /**
     * @return void
     */
    public function create_post_type()
    {

        $labels = array(
            'name'               => __('Footer', "konstruktic-core"),
            'singular_name'      => __('Footer', "konstruktic-core"),
            'add_new'            => __('Add New Footer', "konstruktic-core"),
            'add_new_item'       => __('Add New Footer', "konstruktic-core"),
            'edit_item'          => __('Edit Footer', "konstruktic-core"),
            'new_item'           => __('New Footer', "konstruktic-core"),
            'view_item'          => __('View Footer', "konstruktic-core"),
            'search_items'       => __('Search Footers', "konstruktic-core"),
            'not_found'          => __('No Footers found', "konstruktic-core"),
            'not_found_in_trash' => __('No Footers found in Trash', "konstruktic-core"),
            'parent_item_colon'  => __('Parent Footer:', "konstruktic-core"),
            'menu_name'          => __('Footer Builder', "konstruktic-core"),
        );

        $args = array(
            'labels'              => $labels,
            'hierarchical'        => true,
            'description'         => __('List Footer', "konstruktic-core"),
            'supports'            => array('title', 'editor', 'thumbnail'), //page-attributes, post-formats
            'public'              => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_position'       => 5,
            'menu_icon'           => $this->get_icon(__FILE__),
            'show_in_nav_menus'   => false,
            'publicly_queryable'  => true,
            'exclude_from_search' => true,
            'has_archive'         => true,
            'query_var'           => true,
            'can_export'          => true,
            'rewrite'             => true,
            'capability_type'     => 'post'
        );
        register_post_type('footer', $args);
    }


}

new OSF_Custom_Post_Type_Footer;