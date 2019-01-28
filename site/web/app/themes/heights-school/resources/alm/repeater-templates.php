<!-- Backup of Repeater Templates for ALM. -->

<!-- Default Template -->
<li <?php if (!has_post_thumbnail()) { ?> class="no-img"<?php } ?>>
   <?php if ( has_post_thumbnail() ) { the_post_thumbnail('alm-thumbnail'); }?>
   <h3><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><?php the_title(); ?></a></h3>
   <p class="entry-meta"><?php the_time("F d, Y"); ?></p>
   <?php the_excerpt(); ?>
</li>

<!-- Course Cards -->
<!-- template_1 -->
<li class="hs-repeater-course-item">
  <?php $courseData = hs_get_course_info(); ?>
  <a href="<?php echo get_permalink(); ?>">
    <div class="hs-repeater-course-id is-hidden-mobile">
      <div class="hs-repeater-id">
        <span><?php echo $courseData['abbreviation']; ?></span>
        <span><?php echo $courseData['number']; ?><?php if($courseData['semesters'] == 2){
				echo '/';
				$secondsem = (string)($courseData['number'] + 1);
				echo $secondsem[strlen($secondsem) - 1];
				}
			?>
      	</span>
      </div>
    </div>
    <?php if( get_field('is_required') ): ?>
      <span class="required is-hidden-touch is-block">Required</span>
  	<?php endif; ?>
  </a>
  <div class="hs-repeater-course-info">
    <span class="department"><?php echo $courseData['departments_s']; ?> | <?php echo $courseData['id']; ?></span>
    <h2 class="course_name"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
    <span><?php coauthors_posts_links() ?></span>
    <?php if( get_field('is_required') ): ?>
      <span class="required is-block is-hidden-desktop">* Required Course</span>
  	<?php endif; ?>
  	<?php if( get_field( 'is_ap' ) ): ?>
      <span class="ap has-text-green is-block is-hidden">* AP Course</span>
    <?php endif; ?>
  </div>
</li>

<!-- Productions -->
<!-- template_2 -->
<li class="alm-layout alm-3-col alm-gallery">
	<a href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) { ?>
		<div class="alm-gallery-img-wrap">
			<?php the_post_thumbnail('alm-gallery'); ?>
		</div>
		<?php }?>
		<div class="overlay-details">
   		<div class="vertical-align">
      		<p class="entry-date"><?php the_time("F d, Y"); ?></p>
			   <h3><?php the_title(); ?></h3>
            <?php alm_get_excerpt(16); ?>
   		</div>
		</div>
	</a>
</li>

<!-- News -->
<!-- template_3 -->
<li class="alm-layout alm-3-col <?php alm_is_last($alm_current); ?> alm-blog-card-2">
	<?php if ( has_post_thumbnail() ) { ?>
   <div class="alm-gallery-img-wrap">
      <?php the_post_thumbnail('alm-cta'); ?>
   </div>
   <?php }?>
	<div class="alm-card-details">
   	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
   	<?php alm_get_excerpt(20); ?>
   	<p class="alm-more-link"><a href="<?php the_permalink(); ?>"><?php _e('Continue Reading'); ?></a></p>
	</div>
	<div class="alm-post-author">
		<span class="author-name">
			<?php the_time("M d, Y"); ?>
		</span>
	</div>
</li>

<!-- Clubs -->
<!-- template_4 -->
<li class="hs-repeater-course-item">
  <a href="<?php echo get_permalink(); ?>">
    <div class="hs-repeater-course-id is-hidden-mobile">
      <div class="hs-repeater-id has-background-cover" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
      </div>
    </div>
  </a>
  <div class="hs-repeater-course-info">
  	<?php $grades = get_field('grade_range'); ?>
    <span class="department">Grades: <?php echo $grades['lowest_grade'] . '-' . $grades['highest_grade']; ?> | Location: <?php the_field('location'); ?></span>
    <h2 class="course_name"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
    <span>Advisors: <?php coauthors_posts_links(); ?></span>
  </div>
</li>

<!-- Posts -->
<!-- template_6 -->
<li class="hs-repeater-course-item">
  <a href="<?php echo get_permalink(); ?>">
    <div class="hs-repeater-course-id is-hidden-mobile">
      <div class="hs-repeater-id has-background-cover" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
      </div>
    </div>
  </a>
  <div class="hs-repeater-course-info">
    <span class="department"><?php echo get_the_date(); ?></span>
    <h2 class="course_name"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
    <span>by <?php coauthors_posts_links(); ?></span>
  </div>
</li>
