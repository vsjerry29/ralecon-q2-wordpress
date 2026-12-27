<?php


get_header();

$feedback = array( 'status' => '', 'errors' => array(), 'values' => array() );
$grades   = array();

if ( function_exists( 'gfc_get_enquiry_feedback' ) ) {
	$feedback = gfc_get_enquiry_feedback();
}

if ( function_exists( 'gfc_grade_options' ) ) {
	$grades = gfc_grade_options();
}

$errors = isset( $feedback['errors'] ) ? $feedback['errors'] : array();
$values = isset( $feedback['values'] ) ? $feedback['values'] : array();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-header">
		<div class="container">
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="section">
		<div class="container contact-layout">
			<div class="contact-details-col">
				<div class="map-box">
					<iframe
						title="Workhub by Novel Office, Bengaluru — Google Map"
						src="https://maps.google.com/maps?q=Workhub+by+Novel+Office,+Doddanekundi,+Graphite+India+Main+Road,+Whitefield,+Mahadevapura,+Bengaluru,+Karnataka+560048&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
						loading="lazy"
						allowfullscreen
						referrerpolicy="no-referrer-when-downgrade"
					></iframe>
				</div>

				<div class="contact-info-block">
					<h2>Contact Details</h2>
					<p><strong>Address:</strong><br>Workhub by Novel Office<br>Doddanekundi Area, Graphite India Main Road,<br>Whitefield, KEB Colony, Industrial Area, Mahadevapura,<br>Bengaluru, Karnataka – 560048</p>
					<p><strong>Phone:</strong><br><a href="tel:+918040001234">+91 80 4000 1234</a></p>
					<p><strong>Email:</strong><br><a href="mailto:admissions@greenfield-example.edu">admissions@greenfield-example.edu</a></p>
				</div>

				<?php if ( trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
					<div class="page-content" style="margin-top:20px;">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="enquiry-box" id="enquiry-form">
				<h2>Parent Enquiry Form</h2>
				<p>Please fill in all fields below. Our admissions office will respond promptly.</p>

				<?php if ( 'success' === $feedback['status'] ) : ?>
					<div class="notice notice-success" role="status">
						Thank you for your enquiry. Your message has been saved successfully.
					</div>
				<?php elseif ( 'error' === $feedback['status'] && ! empty( $errors['general'] ) ) : ?>
					<div class="notice notice-error" role="alert">
						<?php echo esc_html( $errors['general'] ); ?>
					</div>
				<?php elseif ( 'error' === $feedback['status'] ) : ?>
					<div class="notice notice-error" role="alert">
						Please fix the errors highlighted below and try again.
					</div>
				<?php endif; ?>

				<form id="gf-enquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
					<input type="hidden" name="action" value="gfc_submit_enquiry">
					<?php wp_nonce_field( 'gfc_submit_enquiry_action', 'gfc_enquiry_nonce' ); ?>

					<div class="hp-field" aria-hidden="true">
						<label for="gfc_website">Leave this blank</label>
						<input type="text" id="gfc_website" name="gfc_website" tabindex="-1" autocomplete="off">
					</div>

					<div class="form-row">
						<label for="parent_name">Parent Name *</label>
						<input type="text" id="parent_name" name="parent_name" maxlength="150" value="<?php echo esc_attr( isset( $values['parent_name'] ) ? $values['parent_name'] : '' ); ?>" required aria-invalid="<?php echo isset( $errors['parent_name'] ) ? 'true' : 'false'; ?>">
						<span class="field-error" id="err-parent_name"><?php echo isset( $errors['parent_name'] ) ? esc_html( $errors['parent_name'] ) : ''; ?></span>
					</div>

					<div class="form-row">
						<label for="email">Email Address *</label>
						<input type="email" id="email" name="email" maxlength="190" value="<?php echo esc_attr( isset( $values['email'] ) ? $values['email'] : '' ); ?>" required aria-invalid="<?php echo isset( $errors['email'] ) ? 'true' : 'false'; ?>">
						<span class="field-error" id="err-email"><?php echo isset( $errors['email'] ) ? esc_html( $errors['email'] ) : ''; ?></span>
					</div>

					<div class="form-row">
						<label for="phone">Phone Number *</label>
						<input type="tel" id="phone" name="phone" maxlength="40" value="<?php echo esc_attr( isset( $values['phone'] ) ? $values['phone'] : '' ); ?>" required aria-invalid="<?php echo isset( $errors['phone'] ) ? 'true' : 'false'; ?>">
						<span class="field-error" id="err-phone"><?php echo isset( $errors['phone'] ) ? esc_html( $errors['phone'] ) : ''; ?></span>
					</div>

					<div class="form-row">
						<label for="grade">Grade Applying For *</label>
						<select id="grade" name="grade" required aria-invalid="<?php echo isset( $errors['grade'] ) ? 'true' : 'false'; ?>">
							<option value="">Select a grade</option>
							<?php
							$selected_grade = isset( $values['grade'] ) ? $values['grade'] : '';
							foreach ( $grades as $g ) :
								?>
								<option value="<?php echo esc_attr( $g ); ?>" <?php selected( $selected_grade, $g ); ?>><?php echo esc_html( $g ); ?></option>
							<?php endforeach; ?>
						</select>
						<span class="field-error" id="err-grade"><?php echo isset( $errors['grade'] ) ? esc_html( $errors['grade'] ) : ''; ?></span>
					</div>

					<div class="form-row">
						<label for="message">Message *</label>
						<textarea id="message" name="message" rows="5" maxlength="2000" required aria-invalid="<?php echo isset( $errors['message'] ) ? 'true' : 'false'; ?>"><?php echo esc_textarea( isset( $values['message'] ) ? $values['message'] : '' ); ?></textarea>
						<span class="field-error" id="err-message"><?php echo isset( $errors['message'] ) ? esc_html( $errors['message'] ) : ''; ?></span>
					</div>

					<button type="submit" class="btn btn-primary btn-block">Submit Enquiry</button>
				</form>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
