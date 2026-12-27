<?php


get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-header">
		<div class="container">
			<p class="article-date"><?php echo esc_html( get_the_date() ); ?></p>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<article class="section">
		<div class="container page-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-featured-image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<?php the_content(); ?>

			<p class="back-link">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'school_news' ) ); ?>">&larr; Back to School News</a>
			</p>
		</div>
	</article>
	<?php
endwhile;

get_footer();
