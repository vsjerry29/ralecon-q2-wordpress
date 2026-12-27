<?php


get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-header">
		<div class="container">
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="section">
		<div class="container page-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-featured-image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
