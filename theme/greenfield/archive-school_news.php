<?php
/**
 * Archive template for School News.
 */

get_header();
$img_dir = get_template_directory_uri() . '/assets/images';
?>

<section class="page-header">
	<div class="container">
		<h1>School News</h1>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php
				while ( have_posts() ) :
					the_post();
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
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p>No news articles have been published yet.</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
