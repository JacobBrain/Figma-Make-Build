<?php
/**
 * Template Part: Contact Form Section
 * Source: ContactSection.tsx
 *
 * @package Acari_Theme
 */

$headline    = get_field( 'contact_headline' ) ?: 'Ready to Get Your Website Off the Ground?';
$description = get_field( 'contact_description' ) ?: "Whether you need a simple website or a fully custom solution, we make the process clear, manageable, and efficient. Our goal is to deliver a website that works for your business today, and continues to support your growth tomorrow.\n\nLet's talk about the right website solution for you.";
$gf_id       = get_field( 'contact_gravity_form_id' );
?>

<section class="section-contact" id="contact">
    <div class="container" style="max-width: 818px;">
        <!-- Heading -->
        <h2 class="mb-4"><?php echo esc_html( $headline ); ?></h2>

        <!-- Description -->
        <div class="contact-description mb-5">
            <?php
            // Split description into paragraphs
            $paragraphs = array_filter( array_map( 'trim', explode( "\n", $description ) ) );
            foreach ( $paragraphs as $idx => $para ) :
                // Last paragraph is bold per design
                if ( $idx === count( $paragraphs ) - 1 && strpos( $para, "Let's talk" ) !== false ) :
            ?>
                <p><strong><?php echo esc_html( $para ); ?></strong></p>
            <?php else : ?>
                <p><?php echo esc_html( $para ); ?></p>
            <?php
                endif;
            endforeach;
            ?>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-wrapper">
            <?php if ( $gf_id && function_exists( 'gravity_form' ) ) : ?>
                <?php gravity_form( intval( $gf_id ), false, false, false, null, true ); ?>
            <?php else : ?>
                <!-- Fallback HTML form (styled to match design) -->
                <form method="post" class="d-flex flex-column align-items-center gap-4">
                    <!-- Name -->
                    <div class="w-100">
                        <label for="contact-name" class="form-label">Name</label>
                        <input type="text" id="contact-name" name="name" class="form-control" placeholder="Enter Name">
                    </div>

                    <!-- Email & Phone -->
                    <div class="row w-100 g-4">
                        <div class="col-md-6">
                            <label for="contact-email" class="form-label">Email</label>
                            <input type="email" id="contact-email" name="email" class="form-control" placeholder="Enter Email">
                        </div>
                        <div class="col-md-6">
                            <label for="contact-phone" class="form-label">Phone</label>
                            <input type="tel" id="contact-phone" name="phone" class="form-control" placeholder="Enter Phone">
                        </div>
                    </div>

                    <!-- Company -->
                    <div class="w-100">
                        <label for="contact-company" class="form-label">Company</label>
                        <input type="text" id="contact-company" name="company" class="form-control" placeholder="Enter Company Name">
                    </div>

                    <!-- Message -->
                    <div class="w-100">
                        <label for="contact-message" class="form-label">How can we help you?</label>
                        <textarea id="contact-message" name="message" class="form-control" rows="4" placeholder="Message"></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-acari">Submit</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
