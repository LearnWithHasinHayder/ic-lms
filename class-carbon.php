<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;
class IC_LMS_CarbonMetabox {
    function __construct() {
        add_action('carbon_fields_register_fields', [$this, 'ic_lms_course_chapters']);
        add_action('carbon_fields_register_fields', [$this, 'ic_lms_chapter_episodes']);
    }

    function ic_lms_course_chapters() {
        Container::make('post_meta', __('Chapters Carbon', 'crb'))
            ->where('post_type', '=', 'course') // only show our new fields on pages
            ->add_fields(array(
                Field::make('complex', 'crb_chapters', 'Chapters')
                    ->set_layout('tabbed-vertical')
                    ->add_fields(array(
                        Field::make('select', 'crb_chapter', 'Chapter')
                            ->add_options([$this, 'get_chapters'])
                    )),
            ));
    }

    function get_chapters() {
        $chapters = get_posts([
            'post_type' => 'chapter',
            'numberposts' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ]);
        $options = [];
        if ($chapters && is_array($chapters)) {
            foreach ($chapters as $chapter) {
                $options[$chapter->ID] = $chapter->post_title;
            }
        }
        return $options;
    }

    function ic_lms_chapter_episodes() {
        Container::make('post_meta', __('Episodes Carbon', 'crb'))
            ->where('post_type', '=', 'chapter') // only show our new fields on pages
            ->add_fields(array(
                Field::make('complex', 'crb_episodes', 'Episodes')
                    ->set_layout('tabbed-vertical')
                    ->add_fields(array(
                        Field::make('text', 'episode_title', 'Title'),
                        Field::make('select', 'video_type', 'Video Type')
                            ->add_options(array(
                                'youtube' => "Youtube",
                                'vimeo' => "Vimeo",
                                'wistia' => "Wistia",
                                'self-hosted' => "Self Hosted",
                            )),
                        Field::make('text', 'video_url', 'Video URL'),
                        Field::make('text', 'length', 'length'),
                        Field::make('text', 'note_link', 'Note Link'),
                        Field::make('text', 'resource_download', 'Resource Link'),
                    )),
            ));
    }
}

new IC_LMS_CarbonMetabox();