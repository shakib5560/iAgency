<?php
/**
 * Template Name: Contact Us - RajTech BD
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri = get_template_directory_uri();

// Handle basic form submission
$message_sent  = false;
$error_message = '';

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['rajtechbd_contact_submit'] ) ) {
    if ( ! isset( $_POST['rajtechbd_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rajtechbd_contact_nonce'] ) ), 'rajtechbd_contact_action' ) ) {
        $error_message = 'Security check failed. Please refresh and try again.';
    } else {
        $name    = isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : '';
        $email   = isset( $_POST['client_email'] ) ? sanitize_email( wp_unslash( $_POST['client_email'] ) ) : '';
        $phone   = isset( $_POST['client_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['client_phone'] ) ) : '';
        $service = isset( $_POST['service_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['service_interest'] ) ) : '';
        $details = isset( $_POST['project_details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['project_details'] ) ) : '';

        if ( ! empty( $name ) && ! empty( $email ) && ! empty( $details ) ) {
            $saved_id = rajtechbd_save_discovery_inquiry( array(
                'client_name'      => $name,
                'client_email'     => $email,
                'client_phone'     => $phone,
                'service_interest' => $service,
                'project_details'  => $details,
            ) );

            if ( is_wp_error( $saved_id ) ) {
                $error_message = 'There was an error saving your request. Please try again.';
            } else {
                $message_sent = true;
            }
        } else {
            $error_message = 'Please fill out all required fields (Name, Email, and Project Scope).';
        }
    }
}

// Check if page is edited with or previewed in Elementor
if ( rajtechbd_is_elementor_active() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <main id="primary" class="site-main w-full">
            <?php the_content(); ?>
        </main>
        <?php
    endwhile;
else :
?>

<main id="primary" class="site-main">

  <!-- Optional Gutenberg Content if user entered any in block editor -->
  <?php
  if ( have_posts() ) {
      while ( have_posts() ) {
          the_post();
          $content = get_the_content();
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-contact.php -->' !== trim( $content ) && '<!-- Contact Page with Elementor support -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= PURE WHITE CONTACT HERO ================= -->
  <section class="bg-white py-16 lg:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Contact</span>
      </nav>

      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-6">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>DIRECT ACCESS TO PRINCIPAL ARCHITECTS</span>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-[-0.035em] leading-[1.08] mb-5 text-[#080707]">
          Schedule a Technical Consultation
        </h1>
        <p class="text-base sm:text-lg text-[#323232] leading-relaxed">
          Have a custom ERP project, website speed bottleneck, or sales automation roadmap? Let's discuss your requirements directly.
        </p>
      </div>
    </div>
  </section>

  <!-- ================= SPLIT ARCHITECTURAL CONTACT GRID ================= -->
  <section class="py-20 lg:py-24 bg-white">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">
        
        <!-- Left Column: Direct Agency Information -->
        <div class="lg:col-span-5">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-2.5 block">
            LOCATION &amp; SLA SUPPORT
          </span>
          <h2 class="liquid-text text-3xl font-extrabold tracking-tight mb-5">
            Kuril <span class="liquid-accent">Corporate Headquarters</span>
          </h2>
          <p class="text-[#323232] text-base leading-relaxed mb-8">
            You're invited to meet our software architects in person at our Dhaka headquarters, or collaborate with us via high-speed video call and dedicated Slack channels.
          </p>

          <!-- Shared-Border Contact Details Ledger -->
          <div class="swiss-grid grid-cols-1 rounded-[2px] mb-6">
            <div class="p-5 bg-[#FAFAFA]">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase mb-1">PRIMARY INBOX</div>
              <a href="mailto:info@rajtechbd.com" class="text-lg font-bold text-[#080707] hover:text-[#C4112F] transition-colors block font-mono-tag">
                info@rajtechbd.com
              </a>
            </div>

            <div class="p-5 bg-white">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase mb-1">CALL &amp; WHATSAPP</div>
              <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="text-lg font-bold text-[#080707] hover:text-[#C4112F] transition-colors font-mono-tag">
                +8801758522846
              </a>
              <p class="text-xs text-[#71717A] mt-1 mb-0">Instant WhatsApp chat &amp; enterprise telephone line</p>
            </div>

            <div class="p-5 bg-[#FAFAFA]">
              <div class="text-[11px] font-mono-tag font-bold text-[#080707] uppercase mb-1">HEADQUARTERS ADDRESS</div>
              <div class="text-base font-bold text-[#080707]">
                House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.
              </div>
              <p class="text-xs text-[#71717A] mt-1 mb-0">Short: Kuril, Vatara, Dhaka-1229 &bull; In-person sprint architecture reviews</p>
            </div>
          </div>

          <!-- Fast SLA Commitment -->
          <div class="p-5 rounded-[2px] border border-[#E4E4E7] border-l-2 border-l-[#C4112F] bg-[#FAFAFA] mb-4">
            <div class="flex items-center gap-2 text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase mb-1">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              <span>GUARANTEED RESPONSE TIME</span>
            </div>
            <p class="text-xs text-[#323232] leading-relaxed m-0">
              We respond to all technical scoping inquiries within 4 business hours. Critical enterprise SLA production alerts are handled under 15 minutes.
            </p>
          </div>

          <!-- Instant Meeting Slot Trigger -->
          <div class="p-5 rounded-[2px] border border-[#E4E4E7] bg-white flex items-center justify-between gap-4">
            <div>
              <div class="text-[11px] font-mono-tag font-bold text-[#080707] uppercase mb-0.5">LIVE CALENDAR BOOKING</div>
              <p class="text-xs text-[#71717A] m-0">Prefer to pick a specific date and time slot directly?</p>
            </div>
            <button type="button" data-open-meeting-modal class="btn-liquid-dark shrink-0 px-4 py-2.5 rounded-[2px] text-xs font-bold font-mono-tag uppercase tracking-wider cursor-pointer">
              <span>Book a Meeting</span>
            </button>
          </div>
        </div>

        <!-- Right Column: Interactive Consultation Booking Form -->
        <div class="lg:col-span-7 bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-7 sm:p-10">
          
          <h3 class="text-2xl font-extrabold text-[#080707] mb-2">Request Technical Discovery</h3>
          <p class="text-sm text-[#71717A] mb-8">Fill out the form below and an engineering lead will review your project scope.</p>

          <?php if ( $message_sent ) : ?>
            <div class="p-5 mb-6 rounded-[2px] bg-white border border-[#080707] border-l-4 border-l-[#047857] text-[#080707]">
              <h4 class="font-bold text-base mb-1">Thank you! Your discovery request has been received.</h4>
              <p class="text-sm text-[#323232] m-0">Our senior engineering leads will review your requirements and reach out within 4 business hours.</p>
            </div>
          <?php elseif ( ! empty( $error_message ) ) : ?>
            <div class="p-4 mb-6 rounded-[2px] bg-[#C4112F]/[0.06] border border-[#C4112F] text-[#C4112F] text-sm font-medium">
              <?php echo esc_html( $error_message ); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="" class="space-y-5">
            <?php wp_nonce_field( 'rajtechbd_contact_action', 'rajtechbd_contact_nonce' ); ?>
            <input type="hidden" name="rajtechbd_contact_submit" value="1">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="client_name" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Full Name <span class="text-[#C4112F]">*</span>
                </label>
                <input type="text" id="client_name" name="client_name" required placeholder="e.g. Md. Shakib" 
                       value="<?php echo isset( $_POST['client_name'] ) ? esc_attr( wp_unslash( $_POST['client_name'] ) ) : ''; ?>" 
                       class="form-input">
              </div>

              <div>
                <label for="client_email" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Business Email <span class="text-[#C4112F]">*</span>
                </label>
                <input type="email" id="client_email" name="client_email" required placeholder="name@company.com" 
                       value="<?php echo isset( $_POST['client_email'] ) ? esc_attr( wp_unslash( $_POST['client_email'] ) ) : ''; ?>" 
                       class="form-input">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="client_phone" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Phone / WhatsApp
                </label>
                <input type="text" id="client_phone" name="client_phone" placeholder="+8801..." 
                       value="<?php echo isset( $_POST['client_phone'] ) ? esc_attr( wp_unslash( $_POST['client_phone'] ) ) : ''; ?>" 
                       class="form-input">
              </div>

              <div>
                <label for="service_interest" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Primary Capability Needed
                </label>
                <select id="service_interest" name="service_interest" class="form-select">
                  <option value="Custom ERP &amp; Inventory" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'Custom ERP & Inventory' ); ?>>Custom ERP &amp; Inventory Platform</option>
                  <option value="WordPress &amp; PageSpeed" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'WordPress & PageSpeed' ); ?>>WordPress / WooCommerce Speed &amp; Block Theme</option>
                  <option value="Shopify Plus" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'Shopify Plus' ); ?>>Shopify Plus &amp; Headless Commerce</option>
                  <option value="Mobile App Development" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'Mobile App Development' ); ?>>Mobile App (Flutter / React Native)</option>
                  <option value="Sales Development &amp; SEO" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'Sales Development & SEO' ); ?>>Sales Funnels &amp; Technical SEO</option>
                  <option value="Other Architecture" <?php selected( isset( $_POST['service_interest'] ) ? $_POST['service_interest'] : '', 'Other Architecture' ); ?>>Other Custom Engineering</option>
                </select>
              </div>
            </div>

            <div>
              <label for="project_details" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                Project Scope &amp; Requirements <span class="text-[#C4112F]">*</span>
              </label>
              <textarea id="project_details" name="project_details" rows="5" required placeholder="Briefly describe your business challenge, existing system, current traffic or timeline..." class="form-textarea"><?php echo isset( $_POST['project_details'] ) ? esc_textarea( wp_unslash( $_POST['project_details'] ) ) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn-liquid w-full py-4 rounded-[2px] font-bold text-sm uppercase font-mono-tag tracking-wider cursor-pointer">
              <span>Submit Technical Scoping Request</span>
            </button>
            <p class="text-xs text-[#71717A] text-center mt-2">
              Confidentiality guaranteed. We are happy to execute standard NDAs prior to in-depth technical discussions.
            </p>
          </form>

        </div>

      </div>

    </div>
  </section>

</main>

<?php
endif;
get_footer();
