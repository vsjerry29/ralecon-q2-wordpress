<?php

get_header();

$settings = gf_get_homepage_settings();
$image_id = absint( $settings['hero_image_id'] );
$img_dir  = get_template_directory_uri() . '/assets/images';

if ( $image_id ) {
	$hero_url = wp_get_attachment_image_url( $image_id, 'gf-hero' );
} else {
	$hero_url = $img_dir . '/hero-campus.jpg';
}
?>

<section class="hero" style="background-image: url('<?php echo esc_url( $hero_url ); ?>');">
	<div class="hero-overlay"></div>
	<div class="container hero-content">
		<div class="hero-inner">
			<h1><?php echo esc_html( $settings['hero_heading'] ); ?></h1>
			<p><?php echo esc_html( $settings['hero_description'] ); ?></p>
			<a href="<?php echo esc_url( $settings['hero_cta_url'] ); ?>" class="btn btn-primary">
				<?php echo esc_html( $settings['hero_cta_label'] ); ?>
			</a>
		</div>
	</div>
</section>

<section class="section">
	<div class="container two-col-layout">
		<div>
			<img src="<?php echo esc_url( $img_dir . '/intro-students.jpg' ); ?>" alt="Students learning together in a classroom">
		</div>
		<div>
			<h2>Welcome to Our School</h2>
			<p>Greenfield International School offers a balanced, structured education from Nursery through Grade 12. Our teachers focus on clear academic foundations, respectful classroom habits, and individual support for every student.</p>
			<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-outline">Read More About Us</a></p>
		</div>
	</div>
</section>

<section class="section section-alt">
	<div class="container">
		<h2>Why Families Choose Greenfield</h2>
		<div class="highlights-columns">
			<ul class="plain-list">
				<li><strong>Structured Curriculum:</strong> Clear progression across Early Years, Primary, Middle, and Senior School.</li>
				<li><strong>Experienced Teachers:</strong> Supportive faculty who know each student and communicate regularly with parents.</li>
			</ul>
			<ul class="plain-list">
				<li><strong>Science &amp; Library Resources:</strong> Practical labs and a well-stocked central library for independent study.</li>
				<li><strong>Sports &amp; Activities:</strong> Physical education, arts, and clubs that encourage teamwork and confidence.</li>
			</ul>
		</div>
	</div>
</section>

<section class="section">
	<div class="container two-col-layout">
		<div>
			<h2>Academic Programmes</h2>
			<p>Learning is organized into four stages so students build steady confidence as they progress:</p>
			<ul class="simple-list">
				<li>Early Years (Nursery &amp; Kindergarten)</li>
				<li>Primary School (Grades 1–5)</li>
				<li>Middle School (Grades 6–8)</li>
				<li>Senior School (Grades 9–12)</li>
			</ul>
		</div>
		<div>
			<img src="<?php echo esc_url( $img_dir . '/academic-lab.jpg' ); ?>" alt="Students working in the science laboratory">
		</div>
	</div>
</section>

<section class="section section-alt">
	<div class="container">
		<h2>Campus &amp; Facilities</h2>
		<div class="gallery-grid">
			<figure>
				<img src="<?php echo esc_url( $img_dir . '/facility-classroom.jpg' ); ?>" alt="Bright classroom">
				<figcaption>Classrooms</figcaption>
			</figure>
			<figure>
				<img src="<?php echo esc_url( $img_dir . '/facility-science.jpg' ); ?>" alt="Science laboratory">
				<figcaption>Science Laboratories</figcaption>
			</figure>
			<figure>
				<img src="<?php echo esc_url( $img_dir . '/facility-library.jpg' ); ?>" alt="School library">
				<figcaption>Library</figcaption>
			</figure>
			<figure>
				<img src="<?php echo esc_url( $img_dir . '/facility-sports.jpg' ); ?>" alt="Sports facilities">
				<figcaption>Sports Facilities</figcaption>
			</figure>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-top">
			<h2>Latest School News</h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'school_news' ) ); ?>">View all news</a>
		</div>

		<?php
		$news_query = new WP_Query(
			array(
				'post_type'           => 'school_news',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'ignore_sticky_posts' => true,
			)
		);
		?>

		<?php if ( $news_query->have_posts() ) : ?>
			<div class="news-grid">
				<?php
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					?>
					<article class="news-item">
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'gf-news-thumb' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( $img_dir . '/news-default.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
							<?php endif; ?>
						</a>
						<p class="news-date"><?php echo esc_html( get_the_date() ); ?></p>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p>No school news articles have been published yet.</p>
		<?php endif; ?>
	</div>
</section>

<section class="cta-section">
	<div class="container cta-inner">
		<div>
			<h2>Interested in Admissions?</h2>
			<p>Admissions are open for Nursery through Grade 12. Get in touch to request information or arrange a visit.</p>
		</div>
		<a href="<?php echo esc_url( home_url( '/contact/#enquiry-form' ) ); ?>" class="btn btn-primary">Send an Enquiry</a>
	</div>
</section>

<?php
get_footer();
