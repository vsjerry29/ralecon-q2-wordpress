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
			<?php the_content(); ?>

			<div class="inline-cta">
				<p>Have a question about eligibility or want to apply?</p>
				<a href="<?php echo esc_url( home_url( '/contact/#enquiry-form' ) ); ?>" class="btn btn-primary">Go to Enquiry Form</a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
