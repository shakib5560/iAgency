<?php
/**
 * Template Name: Payment System - RajTech BD Limited
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri   = get_template_directory_uri();
$contact_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );

// Handle Payment Verification Form Submission
$payment_verified_msg = false;
$payment_error_msg    = '';

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['rajtechbd_payment_verify_submit'] ) ) {
    if ( ! isset( $_POST['rajtechbd_payment_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rajtechbd_payment_nonce'] ) ), 'rajtechbd_payment_action' ) ) {
        $payment_error_msg = 'Security verification failed. Please refresh the page and try again.';
    } else {
        $payer_name       = isset( $_POST['payer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['payer_name'] ) ) : '';
        $payer_email      = isset( $_POST['payer_email'] ) ? sanitize_email( wp_unslash( $_POST['payer_email'] ) ) : '';
        $payer_phone      = isset( $_POST['payer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['payer_phone'] ) ) : '';
        $invoice_no       = isset( $_POST['invoice_no'] ) ? sanitize_text_field( wp_unslash( $_POST['invoice_no'] ) ) : '';
        $payment_method   = isset( $_POST['payment_method'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method'] ) ) : '';
        $amount_paid      = isset( $_POST['amount_paid'] ) ? sanitize_text_field( wp_unslash( $_POST['amount_paid'] ) ) : '';
        $currency         = isset( $_POST['currency'] ) ? sanitize_text_field( wp_unslash( $_POST['currency'] ) ) : 'BDT';
        $transaction_id   = isset( $_POST['transaction_id'] ) ? sanitize_text_field( wp_unslash( $_POST['transaction_id'] ) ) : '';
        $additional_notes = isset( $_POST['additional_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['additional_notes'] ) ) : '';

        if ( ! empty( $payer_name ) && ! empty( $payer_email ) && ! empty( $transaction_id ) && ! empty( $amount_paid ) ) {
            $to      = 'info@rajtechbd.com';
            $subject = 'Payment Verification Submission: ' . $payer_name . ' (' . $amount_paid . ' ' . $currency . ' via ' . $payment_method . ')';
            $body    = "New Payment Verification Submission:\n\n"
                     . "Client Name: $payer_name\n"
                     . "Email: $payer_email\n"
                     . "Phone / WhatsApp: $payer_phone\n"
                     . "Invoice Reference: " . ( $invoice_no ? $invoice_no : 'Not Specified' ) . "\n"
                     . "Payment Channel: $payment_method\n"
                     . "Amount Paid: $amount_paid $currency\n"
                     . "Transaction ID / Cheque / Slip Ref: $transaction_id\n\n"
                     . "Additional Notes:\n$additional_notes\n\n"
                     . "Submitted On: " . current_time( 'mysql' ) . "\n"
                     . "Client IP: " . ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'Unknown' );
            $headers = array(
                'Content-Type: text/plain; charset=UTF-8',
                "Reply-To: $payer_name <$payer_email>",
            );

            wp_mail( $to, $subject, $body, $headers );
            $payment_verified_msg = true;
        } else {
            $payment_error_msg = 'Please complete all required fields (Name, Email, Amount, and Transaction ID / Cheque No.).';
        }
    }
}

// Check if page is edited with or previewed in Elementor
if ( function_exists( 'rajtechbd_is_elementor_active' ) && rajtechbd_is_elementor_active() ) :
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
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-payment-system.php -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-6 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= 1. PURE WHITE CORPORATE BILLING HERO ================= -->
  <section class="bg-white pt-16 pb-20 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Breadcrumb Navigation -->
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Payment System</span>
      </nav>

      <div class="max-w-4xl">
        <!-- Architectural Eyebrow -->
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] text-[11px] font-mono-tag font-bold tracking-[0.1em] uppercase mb-6">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>OFFICIAL CORPORATE BILLING &amp; PAYMENT INFRASTRUCTURE</span>
        </div>

        <!-- Main Headline -->
        <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold tracking-[-0.035em] mb-6 text-[#080707] leading-[1.08]">
          Corporate Multi-Channel <span class="text-[#C4112F]">Payment Architecture</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-base sm:text-lg text-[#323232] max-w-3xl leading-relaxed mb-9">
          RajTech BD Limited provides enterprise clients and global technology partners with bank-grade financial settlement channels. Receive automated invoices, execute transfers with 0% hidden fees, and obtain instant NBR Mushak-6.3 tax receipts.
        </p>

        <!-- 7 Payment Channel Quick Jump Ledger -->
        <div class="flex flex-wrap items-center gap-2">
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#E2136E]" aria-hidden="true"></span>
            <span class="font-bold">bKash</span>
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#ED1C24]" aria-hidden="true"></span>
            <span class="font-bold">Nagad</span>
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span class="font-bold">SSLCommerz</span> Gateway
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#8C3494]" aria-hidden="true"></span>
            <span class="font-bold">Rocket</span>
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#080707]" aria-hidden="true"></span>
            <span class="font-bold">Bank Transfer</span> (DBBL / Wire)
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#323232]" aria-hidden="true"></span>
            <span class="font-bold">Card</span> (Visa / MC / Amex)
          </a>
          <a href="#payment-methods-grid" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-mono-tag text-[#080707] hover:border-[#080707] transition-colors">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#047857]" aria-hidden="true"></span>
            <span class="font-bold">Bank Cheque</span> &amp; Pay Order
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 2. TRUST & SLA HIGHLIGHTS LEDGER ================= -->
  <section class="bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6 py-8">
      <div class="swiss-grid grid-cols-2 md:grid-cols-4 rounded-[2px]">
        <div class="p-5 bg-white">
          <div class="text-xl sm:text-2xl font-extrabold text-[#080707] font-mono-tag">256-Bit SSL</div>
          <p class="text-xs text-[#71717A] mt-1 m-0">Bank-Grade End-to-End Encryption</p>
        </div>
        <div class="p-5 bg-white">
          <div class="text-xl sm:text-2xl font-extrabold text-[#C4112F] font-mono-tag">&lt; 15 Mins</div>
          <p class="text-xs text-[#71717A] mt-1 m-0">Rapid Payment Reconciliation &amp; Receipt</p>
        </div>
        <div class="p-5 bg-white">
          <div class="text-xl sm:text-2xl font-extrabold text-[#080707] font-mono-tag">0% Hidden Fee</div>
          <p class="text-xs text-[#71717A] mt-1 m-0">Direct Bank Wire &amp; Corporate Invoicing</p>
        </div>
        <div class="p-5 bg-white">
          <div class="text-xl sm:text-2xl font-extrabold text-[#080707] font-mono-tag">NBR Compliant</div>
          <p class="text-xs text-[#71717A] mt-1 m-0">Mushak-6.3 VAT &amp; TDS Tax Receipts</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 3. INTERACTIVE CATEGORY TABS ================= -->
  <section class="py-4 bg-white border-b border-[#E4E4E7] sticky top-[68px] z-40">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="flex items-center justify-between gap-4 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
        <span class="text-[11px] font-mono-tag font-bold text-[#71717A] uppercase tracking-wider hidden lg:inline-block shrink-0">
          FILTER CHANNELS:
        </span>
        <div class="flex items-center gap-2 shrink-0" id="payment-filter-group" role="tablist" aria-label="Filter payment channels">
          <button type="button" data-filter="all" aria-selected="true" class="filter-tab-btn active px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold transition-colors bg-[#080707] text-white border border-[#080707] cursor-pointer">
            All Channels (7)
          </button>
          <button type="button" data-filter="mfs" aria-selected="false" class="filter-tab-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold transition-colors bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] cursor-pointer">
            Mobile Wallets (bKash / Nagad / Rocket)
          </button>
          <button type="button" data-filter="ssl-cards" aria-selected="false" class="filter-tab-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold transition-colors bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] cursor-pointer">
            Instant Gateways &amp; Cards (SSLCommerz / Visa)
          </button>
          <button type="button" data-filter="bank-cheque" aria-selected="false" class="filter-tab-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold transition-colors bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] cursor-pointer">
            Corporate Banking &amp; Cheque
          </button>
        </div>
        <a href="#verify-payment" class="btn-liquid hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold uppercase tracking-wider shrink-0">
          <span>Notify Accounts Desk</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ================= 4. ALL 7 PAYMENT METHODS (ARCHITECTURAL LEDGER GRID) ================= -->
  <section class="py-16 sm:py-20 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="max-w-2xl mb-14">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-2.5 block">
          OFFICIAL CORPORATE RAILS
        </span>
        <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight">
          Accepted <span class="liquid-accent">Payment Methods</span>
        </h2>
        <p class="text-sm sm:text-base text-[#323232] mt-3">
          Click the one-click copy button next to any account, number, or routing code to copy it instantly.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="payment-methods-grid">

        <!-- ================= METHOD 1: bKash (MFS) ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 flex flex-col justify-between" data-category="mfs">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 48" class="w-9 h-9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M24 4L34 20H14L24 4Z" fill="#D12053"/>
                    <path d="M14 20L4 36H24L14 20Z" fill="#E2136E"/>
                    <path d="M34 20L24 36H44L34 20Z" fill="#BE185D"/>
                    <path d="M24 24L18 36H30L24 24Z" fill="#FFFFFF"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#D12053] border border-[#E4E4E7] mb-1">
                    MFS &bull; REAL-TIME
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">bKash Payment</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-mono-tag font-bold text-[#080707] bg-[#FAFAFA] px-2.5 py-1 rounded-[2px] border border-[#E4E4E7]">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span> Instant
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              Instant mobile settlement via bKash. You can execute direct <strong class="text-[#080707]">Merchant Payment</strong> or <strong class="text-[#080707]">Send Money</strong> directly from the bKash App or USSD *247#.
            </p>

            <!-- Specifications Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">bKash Merchant Number (Payment):</span>
                <div class="flex items-center gap-2">
                  <span class="font-bold font-mono-tag text-base text-[#080707] bg-white px-2.5 py-0.5 rounded-[2px] border border-[#D4D4D8]" id="bkash-merchant">01758522846</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bkash-merchant" title="Copy Merchant Number" aria-label="Copy bKash Merchant Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">bKash Personal (Send Money):</span>
                <div class="flex items-center gap-2">
                  <span class="font-mono-tag font-bold text-[#080707]" id="bkash-personal">01758522846</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bkash-personal" title="Copy Personal Number" aria-label="Copy bKash Personal Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Reference Code:</span>
                <span class="font-mono-tag font-bold text-[#080707]">Your Invoice No (e.g. RTBD-1048)</span>
              </div>

              <div class="flex items-center justify-between">
                <span class="text-[#71717A] font-medium">Counter Number:</span>
                <span class="font-mono-tag font-bold text-[#080707]">1</span>
              </div>
            </div>

            <!-- Step Instructions -->
            <div class="mb-6">
              <h4 class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-2">How to Pay via bKash App or *247#:</h4>
              <ol class="list-decimal list-inside text-xs text-[#323232] space-y-1.5 leading-relaxed">
                <li>Open <strong>bKash App</strong> and tap <strong>"Make Payment"</strong> (or dial <code class="font-mono-tag bg-[#F4F4F5] px-1 rounded-[2px]">*247#</code> &gt; 3. Payment).</li>
                <li>Enter Merchant Number: <strong class="font-mono-tag text-[#C4112F]">01758522846</strong>.</li>
                <li>Enter Amount as specified in your milestone invoice.</li>
                <li>Enter your <strong>Invoice ID</strong> as Reference and Counter <strong class="font-mono-tag">1</strong>.</li>
                <li>Enter PIN, tap &amp; hold to confirm, and keep the Transaction ID (TrxID).</li>
              </ol>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-[#E4E4E7] gap-3">
            <a href="#verify-payment" class="btn-liquid-dark w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Submit bKash TrxID</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <span class="text-[11px] font-mono-tag text-[#323232] font-bold"><span class="text-[#C4112F]">&#10003;</span> Automated Ledger Reconciliation</span>
          </div>
        </article>

        <!-- ================= METHOD 2: NAGAD (MFS) ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 flex flex-col justify-between" data-category="mfs">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 48" class="w-9 h-9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M24 6C14.06 6 6 14.06 6 24C6 33.94 14.06 42 24 42C33.94 42 42 33.94 42 24C42 14.06 33.94 6 24 6Z" fill="#ED1C24"/>
                    <path d="M20 16L32 24L20 32V16Z" fill="#FFFFFF"/>
                    <circle cx="24" cy="24" r="5" fill="#F7941D"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#C4112F] border border-[#E4E4E7] mb-1">
                    POSTAL DFS &bull; LOW FEE
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">Nagad Payment</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-mono-tag font-bold text-[#080707] bg-[#FAFAFA] px-2.5 py-1 rounded-[2px] border border-[#E4E4E7]">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span> Instant
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              Bangladesh Post Office Digital Financial Service. Enjoy ultra-low transaction overheads, instant SMS confirmations, and 24/7 payment routing.
            </p>

            <!-- Specifications Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Nagad Merchant Number (Payment):</span>
                <div class="flex items-center gap-2">
                  <span class="font-bold font-mono-tag text-base text-[#080707] bg-white px-2.5 py-0.5 rounded-[2px] border border-[#D4D4D8]" id="nagad-merchant">01758522846</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="nagad-merchant" title="Copy Merchant Number" aria-label="Copy Nagad Merchant Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Nagad Personal (Send Money):</span>
                <div class="flex items-center gap-2">
                  <span class="font-mono-tag font-bold text-[#080707]" id="nagad-personal">01758522846</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="nagad-personal" title="Copy Personal Number" aria-label="Copy Nagad Personal Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Reference Code:</span>
                <span class="font-mono-tag font-bold text-[#080707]">Your Invoice No</span>
              </div>

              <div class="flex items-center justify-between">
                <span class="text-[#71717A] font-medium">Counter Number:</span>
                <span class="font-mono-tag font-bold text-[#080707]">1</span>
              </div>
            </div>

            <div class="mb-6">
              <h4 class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-2">Nagad Payment Procedure:</h4>
              <ol class="list-decimal list-inside text-xs text-[#323232] space-y-1.5 leading-relaxed">
                <li>Open <strong>Nagad App</strong> and select <strong>"Merchant Pay"</strong> (or dial <code class="font-mono-tag bg-[#F4F4F5] px-1 rounded-[2px]">*167#</code> &gt; 4. Payment).</li>
                <li>Input Merchant Number: <strong class="font-mono-tag text-[#C4112F]">01758522846</strong>.</li>
                <li>Enter exact Amount matching your invoice.</li>
                <li>Enter your <strong>Invoice ID</strong> as Reference and Counter <strong class="font-mono-tag">1</strong>.</li>
                <li>Type PIN and tap &amp; hold to dispatch. Retain the Nagad Transaction ID.</li>
              </ol>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-[#E4E4E7] gap-3">
            <a href="#verify-payment" class="btn-liquid w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Submit Nagad TrxID</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <span class="text-[11px] font-mono-tag text-[#323232] font-bold"><span class="text-[#C4112F]">&#10003;</span> Lowest MFS Cash-out Overhead</span>
          </div>
        </article>

        <!-- ================= METHOD 3: SSL / SSLCOMMERZ GATEWAY ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] bg-white p-6 sm:p-8 flex flex-col justify-between relative" data-category="ssl-cards">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#C4112F]/[0.06] border border-[#C4112F]/20 flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 48" class="w-9 h-9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M24 4L8 10V22C8 32 15 41 24 44C33 41 40 32 40 22V10L24 4Z" fill="#C4112F" fill-opacity="0.12" stroke="#C4112F" stroke-width="2.5"/>
                    <path d="M16 24L22 30L32 18" stroke="#C4112F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#C4112F]/[0.06] text-[#C4112F] border border-[#C4112F]/20 mb-1">
                    PCI-DSS LEVEL 1 &bull; 30+ CHANNELS
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">SSLCommerz Gateway</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 text-[10.5px] font-mono-tag font-bold text-white bg-[#C4112F] px-2.5 py-1 rounded-[2px] uppercase">
                All-In-One Gateway
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              Bangladesh's largest licensed payment gateway. Pay your invoice in seconds using any Visa, Mastercard, Amex, bKash, Nagad, Rocket, or 30+ internet banking portals in a single encrypted window.
            </p>

            <!-- Specifications Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Integrated Methods:</span>
                <span class="font-bold text-[#080707] text-right">30+ Bank Cards, All MFS &amp; NetBanking</span>
              </div>
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Reconciliation:</span>
                <span class="font-mono-tag font-bold text-[#C4112F]">Instant Automated Webhook</span>
              </div>
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Security Standard:</span>
                <span class="font-mono-tag font-bold text-[#080707]">PCI-DSS Tier 1 Certified</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-[#71717A] font-medium">Instant E-Receipt:</span>
                <span class="text-[#080707] font-bold">Automated PDF Receipt &amp; Invoice Clear</span>
              </div>
            </div>

            <div class="mb-6">
              <h4 class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-2">How to Pay via SSLCommerz:</h4>
              <ol class="list-decimal list-inside text-xs text-[#323232] space-y-1.5 leading-relaxed">
                <li>Click <strong>"Request SSLCommerz Payment Link"</strong> below or open the invoice email.</li>
                <li>Select your preferred option inside the gateway (Card, bKash, Nagad, Rocket, or Bank).</li>
                <li>Complete 2-Factor Authentication (OTP / PIN).</li>
                <li>Your invoice is automatically cleared with an instant downloadable money receipt.</li>
              </ol>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-4 border-t border-[#E4E4E7]">
            <a href="https://wa.me/8801758522846?text=Hello%20RajTech%20BD,%20please%20send%20me%20an%20instant%20SSLCommerz%20payment%20link%20for%20my%20invoice." target="_blank" rel="noopener" class="btn-liquid w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[2px] font-bold text-xs">
              <span>Request SSL Invoice Link</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="#verify-payment" class="btn-liquid-outline w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Verify Paid Gateway Trx</span>
            </a>
          </div>
        </article>

        <!-- ================= METHOD 4: ROCKET (DBBL MFS) ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 flex flex-col justify-between" data-category="mfs">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 48" class="w-9 h-9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M24 4L28 16L38 18L30 26L32 38L24 32L16 38L18 26L10 18L20 16L24 4Z" fill="#8C3494"/>
                    <circle cx="24" cy="24" r="6" fill="#FFFFFF"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#8C3494] border border-[#E4E4E7] mb-1">
                    DBBL MFS &bull; USSD *322#
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">Rocket Payment</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-mono-tag font-bold text-[#080707] bg-[#FAFAFA] px-2.5 py-1 rounded-[2px] border border-[#E4E4E7]">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span> Real-time
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              Dutch-Bangla Bank Limited (DBBL) Rocket mobile banking channel. Direct corporate settlement via 12-digit account number (including check digit).
            </p>

            <!-- Specifications Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Rocket Account Number (12 digits):</span>
                <div class="flex items-center gap-2">
                  <span class="font-bold font-mono-tag text-base text-[#080707] bg-white px-2.5 py-0.5 rounded-[2px] border border-[#D4D4D8]" id="rocket-number">01758522846-8</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="rocket-number" title="Copy Rocket Number" aria-label="Copy Rocket Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Operating Bank:</span>
                <span class="font-mono-tag font-bold text-[#080707]">Dutch-Bangla Bank PLC</span>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Reference Code:</span>
                <span class="font-mono-tag font-bold text-[#080707]">Your Invoice No</span>
              </div>

              <div class="flex items-center justify-between">
                <span class="text-[#71717A] font-medium">USSD Shortcode:</span>
                <span class="font-mono-tag text-[#C4112F] font-bold">*322#</span>
              </div>
            </div>

            <div class="mb-6">
              <h4 class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-2">How to Pay via Rocket:</h4>
              <ol class="list-decimal list-inside text-xs text-[#323232] space-y-1.5 leading-relaxed">
                <li>Open <strong>Rocket App</strong> or dial <code class="font-mono-tag bg-[#F4F4F5] px-1 rounded-[2px]">*322#</code>.</li>
                <li>Select <strong>"Merchant Pay"</strong> or <strong>"Send Money"</strong>.</li>
                <li>Input 12-Digit Rocket Number: <strong class="font-mono-tag text-[#080707]">01758522846-8</strong>.</li>
                <li>Enter exact Amount matching your invoice.</li>
                <li>Enter your <strong>Invoice ID</strong> as Reference and confirm with your 4-digit PIN.</li>
              </ol>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-[#E4E4E7] gap-3">
            <a href="#verify-payment" class="btn-liquid-dark w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Submit Rocket TrxID</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <span class="text-[11px] font-mono-tag text-[#323232] font-bold"><span class="text-[#C4112F]">&#10003;</span> Direct DBBL Network Routing</span>
          </div>
        </article>

        <!-- ================= METHOD 5: CORPORATE BANK TRANSFER ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 flex flex-col justify-between" data-category="bank-cheque">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#080707] flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M24 10L10 18V20H38V18L24 10ZM14 22V32H18V22H14ZM22 22V32H26V22H22ZM30 22V32H34V22H30ZM9 34V36H39V34H9ZM8 38V40H40V38H8Z" fill="#FFFFFF"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#080707] border border-[#E4E4E7] mb-1">
                    EFTN / NPSB / RTGS / SWIFT
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">Corporate Bank Transfer</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1 text-[11px] font-mono-tag font-bold text-[#C4112F] bg-[#C4112F]/[0.05] px-2.5 py-1 rounded-[2px] border border-[#C4112F]/20">
                Zero Surcharge
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              The standard channel for corporate contracts, retainers, and high-value sprints. Supports real-time NPSB, BEFTN clearing, RTGS, and cross-border SWIFT wire transfers.
            </p>

            <!-- Bank Account Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Beneficiary Account Name:</span>
                <div class="flex items-center gap-2">
                  <span class="font-bold text-[#080707] font-mono-tag" id="bank-holder">RAJTECH BD LIMITED</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bank-holder" title="Copy Account Name" aria-label="Copy Account Name">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Bank Name:</span>
                <span class="font-bold text-[#080707]">Dutch-Bangla Bank Limited (DBBL)</span>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Account Number:</span>
                <div class="flex items-center gap-2">
                  <span class="font-bold text-[#080707] font-mono-tag text-sm bg-white px-2.5 py-0.5 rounded-[2px] border border-[#D4D4D8]" id="bank-acc-dbbl">117.110.0038942</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bank-acc-dbbl" title="Copy Account Number" aria-label="Copy Account Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Branch:</span>
                <span class="font-medium text-[#080707]">Kawran Bazar Branch, Dhaka, Bangladesh</span>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[#E4E4E7] pb-2.5 gap-1">
                <span class="text-[#71717A] font-medium">Routing Number (EFTN / NPSB):</span>
                <div class="flex items-center gap-2">
                  <span class="font-mono-tag font-bold text-[#080707]" id="bank-routing">090272891</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bank-routing" title="Copy Routing Number" aria-label="Copy Routing Number">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <span class="text-[#71717A] font-medium">SWIFT Code (International Wire):</span>
                <div class="flex items-center gap-2">
                  <span class="font-mono-tag font-bold text-[#080707] bg-white px-2.5 py-0.5 rounded-[2px] border border-[#D4D4D8]" id="bank-swift">DBBLBDDH</span>
                  <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="bank-swift" title="Copy SWIFT Code" aria-label="Copy SWIFT Code">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-[#E4E4E7] gap-3">
            <a href="#verify-payment" class="btn-liquid-dark w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Submit Wire Transfer Slip</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <span class="text-[11px] font-mono-tag text-[#71717A]">NPSB: Real-time &bull; BEFTN: Same Day</span>
          </div>
        </article>

        <!-- ================= METHOD 6: CARDS (VISA, MASTERCARD, AMEX) ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 flex flex-col justify-between" data-category="ssl-cards">
          <div>
            <div class="flex items-start justify-between gap-4 mb-6">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[2px] bg-[#080707] flex items-center justify-center p-2 shrink-0">
                  <svg viewBox="0 0 48 32" class="w-9 h-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect width="48" height="32" rx="2" fill="#080707"/>
                    <circle cx="18" cy="16" r="8" fill="#C4112F" fill-opacity="0.9"/>
                    <circle cx="30" cy="16" r="8" fill="#F79E1B" fill-opacity="0.85"/>
                    <path d="M24 10.3C22.1 11.8 21 13.7 21 16C21 18.3 22.1 20.2 24 21.7C25.9 20.2 27 18.3 27 16C27 13.7 25.9 11.8 24 10.3Z" fill="#FF5F00"/>
                  </svg>
                </div>
                <div>
                  <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#080707] border border-[#E4E4E7] mb-1">
                    VISA &bull; MASTERCARD &bull; AMEX
                  </span>
                  <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">Debit &amp; Credit Cards</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-mono-tag font-bold text-[#080707] bg-[#FAFAFA] px-2.5 py-1 rounded-[2px] border border-[#E4E4E7]">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span> 3D Secure 2.0
              </span>
            </div>

            <p class="text-sm text-[#323232] leading-relaxed mb-6">
              Accepting all local Bangladeshi and global Visa, Mastercard, and American Express cards. Payments are secured via 3D Secure 2.0 OTP authorization with automated reconciliation.
            </p>

            <!-- Specifications Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 space-y-3 text-xs sm:text-sm">
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Supported Card Networks:</span>
                <span class="font-bold text-[#080707] text-right">Visa, Mastercard, Amex, UnionPay</span>
              </div>
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Supported Currencies:</span>
                <span class="font-mono-tag font-bold text-[#080707]">BDT (৳), USD ($), EUR (€), GBP (£)</span>
              </div>
              <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-2.5">
                <span class="text-[#71717A] font-medium">Security Protocol:</span>
                <span class="font-bold text-[#080707] flex items-center gap-1.5">
                  <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
                  3D Secure 2.0 OTP + 256-Bit SSL
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-[#71717A] font-medium">Invoice Generation:</span>
                <span class="text-[#C4112F] font-bold">Unique Encrypted Checkout Link</span>
              </div>
            </div>

            <div class="mb-6">
              <h4 class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-2">How to Pay via Card:</h4>
              <ol class="list-decimal list-inside text-xs text-[#323232] space-y-1.5 leading-relaxed">
                <li>Open your formal milestone invoice received from RajTech BD.</li>
                <li>Click the secure <strong>"Pay with Card"</strong> button inside your invoice email.</li>
                <li>Enter your 16-digit card number, expiry date, and CVV on the encrypted portal.</li>
                <li>Authenticate using the OTP sent to your phone by your issuing bank.</li>
              </ol>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-4 border-t border-[#E4E4E7]">
            <a href="https://wa.me/8801758522846?text=Hello%20RajTech%20BD%20Finance,%20please%20generate%20a%20Card%20payment%20link%20for%20my%20invoice." target="_blank" rel="noopener" class="btn-liquid w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[2px] font-bold text-xs">
              <span>Request Card Link</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="#verify-payment" class="btn-liquid-outline w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Verify Card Transaction</span>
            </a>
          </div>
        </article>

        <!-- ================= METHOD 7: BANK CHEQUE & PAY ORDER ================= -->
        <article class="payment-card cell-liquid rounded-[2px] border border-[#E4E4E7] bg-white p-6 sm:p-8 lg:col-span-2" data-category="bank-cheque">
          <div class="flex items-start justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-[2px] bg-[#080707] flex items-center justify-center p-2 shrink-0">
                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                  <rect x="10" y="14" width="28" height="20" rx="1" stroke="#FFFFFF" stroke-width="2.5"/>
                  <line x1="15" y1="20" x2="27" y2="20" stroke="#FFFFFF" stroke-width="2" stroke-linecap="square"/>
                  <line x1="15" y1="25" x2="33" y2="25" stroke="#A1A1AA" stroke-width="1.5" stroke-linecap="square"/>
                  <line x1="26" y1="29" x2="33" y2="29" stroke="#C4112F" stroke-width="2" stroke-linecap="square"/>
                </svg>
              </div>
              <div>
                <span class="inline-block px-2 py-0.5 rounded-[2px] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider bg-[#FAFAFA] text-[#080707] border border-[#E4E4E7] mb-1">
                  CORPORATE GOVERNANCE &bull; AUDIT TRAIL
                </span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707]">Bank Cheque &amp; Pay Order</h3>
              </div>
            </div>
            <span class="inline-flex items-center gap-1 text-[11px] font-mono-tag font-bold text-[#C4112F] bg-[#C4112F]/[0.05] px-2.5 py-1 rounded-[2px] border border-[#C4112F]/20">
              Account Payee Only
            </span>
          </div>

          <p class="text-sm text-[#323232] leading-relaxed mb-6">
            Preferred by large corporate finance teams, government institutions, and enterprise ERP procurement desks requiring strict physical accounting vouchers and audit-proof trails.
          </p>

          <!-- Specifications Ledger -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-4 sm:p-5 mb-6 text-xs sm:text-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b md:border-b-0 md:border-r border-[#E4E4E7] pb-2.5 md:pb-0 md:pr-4 gap-1">
              <span class="text-[#71717A] font-medium">Beneficiary / Payee:</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-[#080707] font-mono-tag" id="cheque-payee">RAJTECH BD LIMITED</span>
                <button type="button" class="copy-btn text-[#080707] hover:text-[#C4112F] p-1.5 rounded-[2px] border border-[#E4E4E7] bg-white transition-colors cursor-pointer" data-copy-target="cheque-payee" title="Copy Payee Name" aria-label="Copy Payee Name">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </button>
              </div>
            </div>

            <div class="flex items-center justify-between md:pl-2">
              <span class="text-[#71717A] font-medium">Crossing Specification:</span>
              <span class="font-mono-tag font-bold text-[#C4112F] bg-white px-2.5 py-0.5 rounded-[2px] border border-[#C4112F]/30">
                A/C PAYEE ONLY
              </span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-start justify-between border-t border-[#E4E4E7] pt-2.5 md:pr-4 gap-1">
              <span class="text-[#71717A] font-medium">Delivery Address:</span>
              <span class="font-medium text-[#080707] text-right">
                House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.
              </span>
            </div>

            <div class="flex items-center justify-between border-t border-[#E4E4E7] pt-2.5 md:pl-2">
              <span class="text-[#71717A] font-medium">Clearing Mechanism:</span>
              <span class="font-mono-tag text-[#323232]">Bangladesh Automated Clearing House (BACH)</span>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-[#E4E4E7] gap-3">
            <a href="#verify-payment" class="btn-liquid-dark w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[2px] text-xs font-bold">
              <span>Submit Cheque Deposit Slip</span>
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <span class="text-[11px] font-mono-tag text-[#71717A]">High-Value BACH Clearing: Same Day</span>
          </div>
        </article>

      </div>

    </div>
  </section>

  <!-- ================= 5. INTERACTIVE FEE & VAT SETTLEMENT ESTIMATOR ================= -->
  <section class="py-16 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="bg-white rounded-[2px] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] p-6 sm:p-10">
        <div class="max-w-3xl mb-8">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] block mb-2">
            FINANCIAL TRANSPARENCY
          </span>
          <h2 class="liquid-text text-2xl sm:text-3xl font-extrabold tracking-tight">
            Interactive Fee &amp; <span class="liquid-accent">VAT Settlement Estimator</span>
          </h2>
          <p class="text-sm text-[#323232] mt-2">
            Calculate exact net receivable amounts, gateway processing charges, and 5% NBR Mushak-6.3 VAT for your invoice.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
          
          <!-- Controls Column -->
          <div class="md:col-span-6 space-y-4">
            <div>
              <label for="calc-channel" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-1.5">
                Select Payment Channel:
              </label>
              <select id="calc-channel" class="form-select text-sm font-medium">
                <option value="bank">Corporate Bank Transfer (0.00% Surcharge)</option>
                <option value="cheque">Bank Cheque / Pay Order (0.00% Surcharge)</option>
                <option value="ssl">SSLCommerz Gateway (2.00% Gateway Fee)</option>
                <option value="bkash">bKash Payment (1.50% MFS Fee)</option>
                <option value="nagad">Nagad Payment (1.45% MFS Fee)</option>
                <option value="rocket">Rocket Payment (1.50% MFS Fee)</option>
                <option value="card">Credit / Debit Card Direct (2.50% Interchange)</option>
              </select>
            </div>

            <div>
              <label for="calc-amount" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-1.5">
                Invoice Amount (BDT):
              </label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-[#71717A]">৳</span>
                <input type="number" id="calc-amount" value="50000" min="500" step="100" class="form-input pl-8 font-mono-tag font-bold">
              </div>
            </div>

            <div class="flex items-center gap-2.5 pt-2">
              <input type="checkbox" id="calc-include-vat" checked class="w-4 h-4 rounded-[2px] accent-[#C4112F]">
              <label for="calc-include-vat" class="text-xs text-[#323232] font-medium cursor-pointer">
                Include 5% Government VAT (Mushak-6.3 Standard)
              </label>
            </div>
          </div>

          <!-- Dynamic Output Card -->
          <div class="md:col-span-6 bg-[#080707] rounded-[2px] p-6 text-white border border-[#27272A]">
            <div class="text-xs font-mono-tag text-[#C4112F] font-bold uppercase tracking-wider mb-4 pb-2.5 border-b border-[#27272A]">
              ESTIMATED SETTLEMENT BREAKDOWN
            </div>

            <div class="space-y-3 text-xs sm:text-sm">
              <div class="flex justify-between text-[#D4D4D8]">
                <span>Base Invoice Amount:</span>
                <span class="font-mono-tag font-bold text-white" id="calc-out-base">৳50,000.00</span>
              </div>
              <div class="flex justify-between text-[#D4D4D8]">
                <span>Payment Gateway / Channel Fee:</span>
                <span class="font-mono-tag text-white" id="calc-out-fee">৳0.00 (0%)</span>
              </div>
              <div class="flex justify-between text-[#D4D4D8]">
                <span>Mushak-6.3 VAT (5%):</span>
                <span class="font-mono-tag text-[#C4112F]" id="calc-out-vat">৳2,500.00</span>
              </div>
              <div class="pt-3 border-t border-[#27272A] flex justify-between items-center text-sm sm:text-base">
                <span class="font-bold text-white">Total Payable Amount:</span>
                <span class="font-mono-tag font-extrabold text-xl text-white" id="calc-out-total">৳52,500.00</span>
              </div>
            </div>

            <div class="mt-4 pt-3 border-t border-[#27272A] text-[11px] text-[#A1A1AA]">
              * Official stamped digital tax voucher is automatically dispatched upon receipt clearance.
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>

  <!-- ================= 6. 4-STEP ARCHITECTURAL WORKFLOW ================= -->
  <section data-liquid-section class="py-20 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="max-w-2xl mb-10">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-2.5 block">
          TRANSPARENT BILLING PROTOCOL
        </span>
        <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight">
          How Corporate Billing &amp; <span class="liquid-accent">Settlement Works</span>
        </h2>
        <p class="text-sm sm:text-base text-[#323232] mt-3">
          Every financial transaction at RajTech BD Limited follows a deterministic 4-step governance cycle.
        </p>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 rounded-[2px]">
        <div class="cell-liquid bg-white p-7">
          <div class="w-9 h-9 rounded-[2px] bg-[#080707] text-white flex items-center justify-center font-mono-tag font-bold text-sm mb-4">01</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Receive Invoice</h3>
          <p class="text-xs sm:text-sm text-[#323232] leading-relaxed">
            Our finance desk issues an itemized digital invoice with deliverables, contract reference, and unique Invoice Number (<code class="font-mono-tag bg-[#F4F4F5] px-1 py-0.5 rounded-[2px] text-[11px]">RTBD-2026-XXXX</code>).
          </p>
        </div>

        <div class="cell-liquid bg-white p-7">
          <div class="w-9 h-9 rounded-[2px] bg-[#080707] text-white flex items-center justify-center font-mono-tag font-bold text-sm mb-4">02</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Select Channel</h3>
          <p class="text-xs sm:text-sm text-[#323232] leading-relaxed">
            Choose your preferred rail: bKash, Nagad, SSLCommerz, Rocket, Bank Wire (DBBL), Card, or Cheque.
          </p>
        </div>

        <div class="cell-liquid bg-white p-7">
          <div class="w-9 h-9 rounded-[2px] bg-[#C4112F] text-white flex items-center justify-center font-mono-tag font-bold text-sm mb-4">03</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Reconcile TrxID</h3>
          <p class="text-xs sm:text-sm text-[#323232] leading-relaxed">
            Submit your Transaction ID or wire counterfoil below or via WhatsApp. Funds are matched against your invoice within 15 minutes.
          </p>
        </div>

        <div class="cell-liquid bg-white p-7">
          <div class="w-9 h-9 rounded-[2px] bg-[#080707] text-white flex items-center justify-center font-mono-tag font-bold text-sm mb-4">04</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Digital Receipt</h3>
          <p class="text-xs sm:text-sm text-[#323232] leading-relaxed">
            Receive an official digitally signed money receipt and Mushak-6.3 VAT certificate for corporate tax records.
          </p>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 7. PAYMENT NOTIFICATION & VERIFICATION FORM ================= -->
  <section id="verify-payment" class="py-20 sm:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        
        <!-- Left Column: Verification Guidelines & Direct Contacts -->
        <div class="lg:col-span-5">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-2.5 block">
            RAPID RECONCILIATION
          </span>
          <h2 class="liquid-text text-3xl font-extrabold tracking-tight mb-4">
            Notify the <span class="liquid-accent">Accounts Desk</span>
          </h2>
          <p class="text-base text-[#323232] leading-relaxed mb-8">
            Completed a payment via bKash, Nagad, SSLCommerz, Rocket, Bank Wire, Card, or Cheque? Submit your transaction reference here for expedited verification and rapid money receipt dispatch.
          </p>

          <!-- Accounts Desk Contact Ledger -->
          <div class="swiss-grid grid-cols-1 rounded-[2px] mb-8">
            <div class="p-5 bg-[#FAFAFA]">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase mb-1">DEDICATED BILLING DESK</div>
              <a href="mailto:info@rajtechbd.com" class="text-lg font-bold text-[#080707] hover:text-[#C4112F] transition-colors block font-mono-tag">
                info@rajtechbd.com
              </a>
            </div>

            <div class="p-5 bg-white">
              <div class="text-[11px] font-mono-tag font-bold text-[#080707] uppercase mb-1">DIRECT WHATSAPP CONFIRMATION</div>
              <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="text-lg font-bold text-[#080707] hover:text-[#C4112F] transition-colors block font-mono-tag">
                +8801758522846
              </a>
              <div class="text-xs text-[#71717A] mt-1">Send payment screenshot for sub-15 minute clearance</div>
            </div>

            <div class="p-5 bg-[#FAFAFA]">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase mb-1">CORPORATE BILLING ADDRESS</div>
              <div class="text-sm font-medium text-[#080707]">
                RajTech BD Limited, House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Verification Form -->
        <div class="lg:col-span-7 bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-6 sm:p-10">
          
          <div class="mb-8">
            <h3 class="text-2xl font-extrabold text-[#080707] mb-2">Payment Verification Form</h3>
            <p class="text-xs sm:text-sm text-[#71717A]">
              Fill out this form and our automated ledger will link the payment directly to your customer account.
            </p>
          </div>

          <?php if ( $payment_verified_msg ) : ?>
            <div class="p-5 rounded-[2px] bg-white border border-[#080707] border-l-4 border-l-[#047857] text-[#080707] text-sm mb-6 flex items-start gap-3">
              <svg class="w-5 h-5 text-[#047857] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
              <div>
                <strong class="font-bold">Payment Details Received Successfully!</strong>
                <p class="mt-1 text-xs text-[#323232] leading-relaxed">
                  Our accounts team has been notified. You will receive an official stamped Money Receipt and updated ledger voucher via email shortly.
                </p>
              </div>
            </div>
          <?php endif; ?>

          <?php if ( ! empty( $payment_error_msg ) ) : ?>
            <div class="p-4 rounded-[2px] bg-[#C4112F]/[0.06] border border-[#C4112F] text-[#C4112F] text-sm mb-6 font-medium">
              <?php echo esc_html( $payment_error_msg ); ?>
            </div>
          <?php endif; ?>

          <form action="<?php echo esc_url( home_url( '/payment-system/#verify-payment' ) ); ?>" method="POST" class="space-y-5">
            <?php wp_nonce_field( 'rajtechbd_payment_action', 'rajtechbd_payment_nonce' ); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="payer_name" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Client / Company Name *
                </label>
                <input type="text" id="payer_name" name="payer_name" required placeholder="e.g. TechnoSoft Ltd / Shakib" class="form-input">
              </div>

              <div>
                <label for="payer_email" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Corporate Email *
                </label>
                <input type="email" id="payer_email" name="payer_email" required placeholder="accounts@company.com" class="form-input">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="payer_phone" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Phone / WhatsApp
                </label>
                <input type="text" id="payer_phone" name="payer_phone" placeholder="+8801..." class="form-input">
              </div>

              <div>
                <label for="invoice_no" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Invoice Number
                </label>
                <input type="text" id="invoice_no" name="invoice_no" placeholder="e.g. RTBD-2026-1048" class="form-input">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
              <div class="sm:col-span-1">
                <label for="payment_method" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Channel Used *
                </label>
                <select id="payment_method" name="payment_method" required class="form-select">
                  <option value="bKash">bKash (Payment / Send Money)</option>
                  <option value="Nagad">Nagad (Payment / Send Money)</option>
                  <option value="SSLCommerz">SSLCommerz (Instant Gateway)</option>
                  <option value="Rocket">Rocket (DBBL MFS)</option>
                  <option value="Bank Transfer">Corporate Bank Transfer (DBBL)</option>
                  <option value="Card">Credit / Debit Card (Visa/MC/Amex)</option>
                  <option value="Bank Cheque">Bank Cheque / Pay Order</option>
                  <option value="SWIFT Wire">International SWIFT Wire</option>
                </select>
              </div>

              <div class="sm:col-span-1">
                <label for="amount_paid" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Amount Paid *
                </label>
                <input type="number" step="any" id="amount_paid" name="amount_paid" required placeholder="e.g. 50000" class="form-input">
              </div>

              <div class="sm:col-span-1">
                <label for="currency" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                  Currency *
                </label>
                <select id="currency" name="currency" class="form-select">
                  <option value="BDT" selected>BDT (৳)</option>
                  <option value="USD">USD ($)</option>
                  <option value="EUR">EUR (€)</option>
                  <option value="GBP">GBP (£)</option>
                </select>
              </div>
            </div>

            <div>
              <label for="transaction_id" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                Transaction ID (TrxID) / Cheque No / Slip Ref *
              </label>
              <input type="text" id="transaction_id" name="transaction_id" required placeholder="e.g. BL9408221 / Cheque #004921 / NPSB Ref" class="form-input font-mono-tag font-bold">
            </div>

            <div>
              <label for="additional_notes" class="block text-xs font-bold font-mono-tag text-[#080707] uppercase mb-2">
                Additional Notes or Milestone Reference (Optional)
              </label>
              <textarea id="additional_notes" name="additional_notes" rows="3" placeholder="e.g. 50% Milestone settlement for Cloud ERP deployment." class="form-textarea"></textarea>
            </div>

            <button type="submit" name="rajtechbd_payment_verify_submit" value="1" class="btn-liquid w-full py-3.5 rounded-[2px] font-bold text-sm flex items-center justify-center gap-2 cursor-pointer">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              <span>Submit for Verification</span>
            </button>
          </form>

        </div>

      </div>

    </div>
  </section>

  <!-- ================= 8. FREQUENTLY ASKED QUESTIONS (PAYMENT SYSTEM) ================= -->
  <section class="py-20 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[860px] mx-auto px-6">
      
      <div class="mb-12">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] block mb-2">
          HELP &amp; INVOICING COMPLIANCE
        </span>
        <h2 class="liquid-text text-3xl font-extrabold tracking-tight">
          Payment System <span class="liquid-accent">Frequently Asked Questions</span>
        </h2>
      </div>

      <div class="space-y-3">
        
        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]" open>
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>Can international clients pay in USD, EUR, or GBP?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            Yes. International technology partners can settle invoices via <strong>International SWIFT Wire</strong> directly into our corporate account at Dutch-Bangla Bank Limited, or via <strong>Visa, Mastercard, and American Express</strong> through our encrypted multi-currency checkout links.
          </div>
        </details>

        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]">
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>Do you provide NBR Mushak-6.3 VAT Receipts?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            Absolutely. RajTech BD Limited is a registered corporate entity under RJSC and NBR. Every client invoice qualifies for official <strong>Mushak-6.3 VAT</strong> documentation and withholding tax (TDS/VDS) certificates in compliance with Bangladesh Tax Laws.
          </div>
        </details>

        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]">
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>What should I write in the "Reference" box for mobile banking?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            Always write your official <strong>Invoice Number</strong> (e.g. <code class="font-mono-tag bg-[#F4F4F5] px-1 py-0.5 rounded-[2px] text-xs">RTBD-1048</code>) or your company name. This allows our accounting software to instantly match and clear the ledger.
          </div>
        </details>

        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]">
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>How do we deliver an Account Payee Bank Cheque or Pay Order?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            Bank Cheques and Pay Orders must be drawn in favor of <strong>"RajTech BD Limited"</strong> and crossed <strong>"Account Payee Only"</strong>. You can deliver it directly to our headquarters in Kuril, Vatara, Dhaka-1229, dispatch via registered courier with tracking, or deposit into our DBBL account at any branch across Bangladesh.
          </div>
        </details>

        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]">
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>How does the SSLCommerz Instant Online Checkout work?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            SSLCommerz is our unified online gateway. When you receive a payment link, you can pay using any local or international credit/debit card, bKash, Nagad, Rocket, Upay, or internet banking portals (City Touch, EBL, Islami Bank, DBBL NexusPay, etc.). Clearance is instant with zero manual verification needed.
          </div>
        </details>

        <details class="group bg-white border border-[#E4E4E7] rounded-[2px] p-5 transition-colors open:border-[#080707]">
          <summary class="flex items-center justify-between cursor-pointer list-none text-base font-bold text-[#080707] group-hover:text-[#C4112F] select-none">
            <span>What happens if I enter an incorrect reference or make a partial transfer?</span>
            <span class="text-[#71717A] transition-transform group-open:rotate-180">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
          </summary>
          <div class="mt-4 pt-3 border-t border-[#E4E4E7] text-sm text-[#323232] leading-relaxed">
            Simply send your Transaction ID (TrxID) or bank deposit slip screenshot directly to our WhatsApp hotline at <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="text-[#C4112F] font-bold font-mono-tag">+8801758522846</a> or email <a href="mailto:info@rajtechbd.com" class="text-[#C4112F] font-bold font-mono-tag">info@rajtechbd.com</a>. An accounts executive will manually verify the funds with the bank and match it to your invoice within minutes.
          </div>
        </details>

      </div>

    </div>
  </section>

  <!-- ================= 9. BOTTOM CONVERSION CTA BANNER ================= -->
  <section class="bg-white py-20">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 sm:p-14 text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-4 text-[#080707]">
          Need a Custom Invoice or International Wire Instructions?
        </h2>
        <p class="text-sm sm:text-base text-[#323232] max-w-2xl mx-auto mb-8">
          Our finance leads can generate formal pro-forma invoices, milestone payment agreements, or dedicated SWIFT clearing instructions tailored to your corporate procurement requirements.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3.5">
          <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-6 py-3.5 rounded-[2px] font-bold text-sm">
            <span>Contact Billing &amp; Finance Desk</span>
          </a>
          <a href="https://wa.me/8801758522846?text=Hello%20RajTech%20BD%20Finance,%20I%20need%20assistance%20with%20an%20invoice%20payment." target="_blank" rel="noopener" class="btn-liquid-outline px-6 py-3.5 rounded-[2px] font-bold text-sm inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span>Chat with Accounts on WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TOAST NOTIFICATION POPUP (SHARP 2px) ================= -->
  <div id="payment-toast" class="fixed bottom-20 right-6 z-50 transform translate-y-16 opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-3 px-4 py-3 rounded-[2px] bg-[#080707] text-white shadow-xl border border-[#27272A] text-xs font-mono-tag" role="status" aria-live="polite">
    <span class="w-1.5 h-3.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
    <span id="payment-toast-msg">Copied to clipboard!</span>
  </div>

  <!-- ================= INLINE OPTIMIZED JAVASCRIPT ================= -->
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const copyButtons = document.querySelectorAll('.copy-btn');
    const toast = document.getElementById('payment-toast');
    const toastMsg = document.getElementById('payment-toast-msg');
    let toastTimeout;

    copyButtons.forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('data-copy-target');
        const targetEl = document.getElementById(targetId);
        if (!targetEl) return;

        const textToCopy = targetEl.innerText.trim();
        navigator.clipboard.writeText(textToCopy).then(() => {
          const originalHTML = this.innerHTML;
          this.innerHTML = '<svg class="w-4 h-4 text-[#C4112F]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
          setTimeout(() => {
            this.innerHTML = originalHTML;
          }, 2000);

          if (toast && toastMsg) {
            toastMsg.textContent = 'Copied: ' + textToCopy;
            toast.classList.remove('translate-y-16', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
              toast.classList.add('translate-y-16', 'opacity-0', 'pointer-events-none');
              toast.classList.remove('translate-y-0', 'opacity-100');
            }, 3000);
          }
        }).catch(err => {
          console.error('Failed to copy: ', err);
        });
      });
    });

    const filterButtons = document.querySelectorAll('.filter-tab-btn');
    const cards = document.querySelectorAll('.payment-card');

    filterButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        filterButtons.forEach(b => {
          b.classList.remove('active', 'bg-[#080707]', 'text-white', 'border-[#080707]');
          b.classList.add('bg-white', 'text-[#323232]', 'border-[#E4E4E7]');
          b.setAttribute('aria-selected', 'false');
        });
        this.classList.add('active', 'bg-[#080707]', 'text-white', 'border-[#080707]');
        this.classList.remove('bg-white', 'text-[#323232]', 'border-[#E4E4E7]');
        this.setAttribute('aria-selected', 'true');

        const filter = this.getAttribute('data-filter');

        cards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (filter === 'all' || (category && category.indexOf(filter) !== -1)) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    const calcChannel = document.getElementById('calc-channel');
    const calcAmount = document.getElementById('calc-amount');
    const calcVatCheck = document.getElementById('calc-include-vat');
    const outBase = document.getElementById('calc-out-base');
    const outFee = document.getElementById('calc-out-fee');
    const outVat = document.getElementById('calc-out-vat');
    const outTotal = document.getElementById('calc-out-total');

    const rates = {
      bank: { feePct: 0.00, label: '৳0.00 (0% Free)' },
      cheque: { feePct: 0.00, label: '৳0.00 (0% Free)' },
      ssl: { feePct: 0.02, label: '2.00%' },
      bkash: { feePct: 0.015, label: '1.50%' },
      nagad: { feePct: 0.0145, label: '1.45%' },
      rocket: { feePct: 0.015, label: '1.50%' },
      card: { feePct: 0.025, label: '2.50%' }
    };

    function recalculate() {
      if (!calcAmount || !calcChannel) return;
      const amt = parseFloat(calcAmount.value) || 0;
      const channel = calcChannel.value || 'bank';
      const config = rates[channel] || { feePct: 0, label: '0%' };

      const fee = amt * config.feePct;
      const vat = (calcVatCheck && calcVatCheck.checked) ? (amt * 0.05) : 0;
      const total = amt + fee + vat;

      const fmt = num => '৳' + Number(num).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

      if (outBase) outBase.textContent = fmt(amt);
      if (outFee) outFee.textContent = config.feePct === 0 ? '৳0.00 (0% Free)' : fmt(fee) + ' (' + config.label + ')';
      if (outVat) outVat.textContent = fmt(vat) + (vat > 0 ? ' (5%)' : ' (0%)');
      if (outTotal) outTotal.textContent = fmt(total);
    }

    if (calcChannel && calcAmount) {
      calcChannel.addEventListener('change', recalculate);
      calcAmount.addEventListener('input', recalculate);
      if (calcVatCheck) calcVatCheck.addEventListener('change', recalculate);
      recalculate();
    }
  });
  </script>

</main>

<?php
endif;
get_footer();
