</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<h3 class="footer-heading">Greenfield International School</h3>
				<p>An independent school serving learners from Nursery through Grade 12.</p>
			</div>

			<div>
				<h3 class="footer-heading">Quick Links</h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-links',
						'fallback_cb'    => 'gf_fallback_menu',
					)
				);
				?>
			</div>

			<div>
				<h3 class="footer-heading">Contact</h3>
				<p>
					Workhub by Novel Office<br>
					Doddanekundi Area, Graphite India Main Road,<br>
					Whitefield, KEB Colony, Industrial Area, Mahadevapura,<br>
					Bengaluru, Karnataka – 560048<br>
					<a href="tel:+918040001234">+91 80 4000 1234</a><br>
					<a href="mailto:admissions@greenfield.edu">admissions@greenfield.edu</a>
				</p>
			</div>
		</div>

		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Greenfield International School. All rights reserved.</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
