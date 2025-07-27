<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Course</title>
    <?php
    wp_head();
    ?>
</head>

<body>
    <?php
    the_post();
    ?>
    <h1>
        <?php echo get_the_ID();?> - <?php the_title(); ?>
    </h1>
    <p>
        <?php the_excerpt();?>
    </p>
    <p>
        <h2>Chapters</h2>
        <?php 
        $chapters = carbon_get_the_post_meta('crb_chapters');
        echo "<pre>";
        print_r($chapters);
        echo "</pre>";

        $chapters_metabox = rwmb_meta( 'course_chapters' );
        echo "<pre>";
        print_r($chapters_metabox);
        echo "</pre>";

        $chpaters_cmb2 = get_post_meta(get_the_ID(),'ic_lms_course_chapters', true);
        echo "<pre>";
        print_r($chpaters_cmb2);
        echo "</pre>";
        ?>
    </p>
    <?php wp_footer(); ?>
</body>

</html>