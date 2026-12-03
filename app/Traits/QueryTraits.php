<?php
/**
 * PostTraits
 */

namespace RadiusHotelCore\Traits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait QueryTraits {
	protected function query( $object ) {
		$object->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'radiushotel-core' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'radiushotel-core' ),
				'description' => __( 'Enter number of post to show.', 'radiushotel-core' ),
				'default'     => '12',
			]
		);

		$object->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'By Posts', 'radiushotel-core' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$object->add_control(
			'category',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'By Categories', 'radiushotel-core' ),
				'source_name'          => 'taxonomy',
				'source_type'          => 'category',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 1,
			]
		);

		$object->add_control(
			'post_tag',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'By Tags', 'radiushotel-core' ),
				'source_name'          => 'taxonomy',
				'source_type'          => 'post_tag',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 1,
			]
		);

		$object->add_control(
			'tax_relation',
			[
				'label'   => __( 'Taxonomy Relation', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'OR'  => __( 'OR', 'radiushotel-core' ),
					'AND' => __( 'AND', 'radiushotel-core' ),
				],
				'default' => 'OR',
			]
		);

		$object->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'radiushotel-core' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'radiushotel-core' ),
				'description' => __( 'Number of post to displace or pass over. The offset parameter is ignored when post limit => -1 (show all posts) is used.', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'exclude',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Exclude posts', 'radiushotel-core' ),
				'description'          => __( 'Choose posts for exclude', 'radiushotel-core' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$object->add_control(
			'orderby',
			[
				'label'   => __( 'Order by', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date'           => __( 'Date', 'radiushotel-core' ),
					'ID'             => __( 'Order by post ID', 'radiushotel-core' ),
					'author'         => __( 'Author', 'radiushotel-core' ),
					'title'          => __( 'Title', 'radiushotel-core' ),
					'modified'       => __( 'Last modified date', 'radiushotel-core' ),
					'parent'         => __( 'Post parent ID', 'radiushotel-core' ),
					'comment_count'  => __( 'Number of comments', 'radiushotel-core' ),
					'menu_order'     => __( 'Menu order', 'radiushotel-core' ),
					'meta_value'     => __( 'Meta value', 'radiushotel-core' ),
					'meta_value_num' => __( 'Meta value number', 'radiushotel-core' ),
					'rand'           => __( 'Random order', 'radiushotel-core' ),
				],
			]
		);

		$object->add_control(
			'order',
			[
				'label'   => __( 'Sort order', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'ASC'  => __( 'ASC', 'radiushotel-core' ),
					'DESC' => __( 'DESC', 'radiushotel-core' ),
				],
			]
		);
	}
}