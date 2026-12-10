<?php
/**
 * Template Name: Privacy Policy - RajTech BD Ltd.
 *
 * @package RajTech_BD
 */

get_header();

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

  <!-- Pure White Header Banner -->
  <section class="bg-white py-16 border-b border-[#E4E4E7]">
    <div class="max-w-[960px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Privacy Policy</span>
      </nav>

      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-4">
        <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
        <span>LEGAL &amp; DATA GOVERNANCE</span>
      </div>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#080707] tracking-[-0.03em] mb-3">
        Privacy &amp; Data Protection Policy
      </h1>
      <p class="text-xs font-mono-tag text-[#71717A]">
        Effective Date: January 1, 2026 &bull; RajTech BD Limited (Incorporated in Dhaka, Bangladesh)
      </p>
    </div>
  </section>

  <!-- Legal Body -->
  <article class="py-16 bg-white">
    <div class="max-w-[960px] mx-auto px-6 entry-content text-[16px] leading-[1.82] text-[#323232]">
      
      <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-l-2 border-l-[#C4112F] p-5 rounded-r-[2px] mb-10">
        <p class="text-sm m-0 text-[#080707]">
          <strong>Corporate Commitment:</strong> RajTech BD Limited is a privately incorporated software engineering, enterprise ERP, modern web, and AI systems development company registered under the Companies Act of Bangladesh (Act XVIII of 1994). We maintain bank-grade confidentiality, strict non-disclosure obligations, and zero unauthorized data harvesting.
        </p>
      </div>

      <h2>1. Corporate Scope &amp; Applicable Laws</h2>
      <p>
        This Privacy Policy governs the manner in which <strong>RajTech BD Limited</strong> collects, uses, maintains, and safeguards information collected from users, clients, partners, and enterprise customers across our websites, custom ERP architectures, AI systems, mobile applications, and hosting infrastructures in accordance with the <strong>Information and Communication Technology (ICT) Act of Bangladesh</strong> and international data privacy regulations (GDPR).
      </p>

      <h2>2. Enterprise Client Data &amp; Source Code Confidentiality</h2>
      <p>
        During the engineering, audit, development, or migration of custom ERP, logistics, accounting, or database systems:
      </p>
      <ul>
        <li><strong>100% Client Ownership:</strong> All business records, customer transactions, inventory logs, accounting books, and custom software codebases remain the exclusive property of the client.</li>
        <li><strong>No Third-Party Reselling:</strong> RajTech BD Limited never monetizes, rents, or discloses proprietary client data or operational trade secrets to any third party.</li>
        <li><strong>Standard NDAs:</strong> We routinely execute mutual Non-Disclosure Agreements (NDAs) prior to architectural scoping and code review sprints.</li>
      </ul>

      <h2>3. Artificial Intelligence &amp; Machine Learning Data Guardrails</h2>
      <p>
        When RajTech BD Limited architects custom AI pipelines, automated sales development bots, or neural models:
      </p>
      <ul>
        <li>Client operational data, internal documents, and private communications are <strong>never</strong> ingested into public foundation models (e.g. OpenAI public training pools) without explicit written agreement.</li>
        <li>All private embeddings and vector databases (pgvector, Redis) are isolated within dedicated virtual private clouds (VPC).</li>
      </ul>

      <h2>4. Information Security &amp; Database Safeguards</h2>
      <p>
        We adopt strict data collection, storage, and processing practices paired with multi-layer SSL/TLS encryption, automated nightly encrypted off-site backups, row-level database authorization, and role-based access control (RBAC) to protect against unauthorized access, alteration, or disclosure.
      </p>

      <h2>5. Corporate Headquarters &amp; Grievance Contact</h2>
      <p>
        For inquiries regarding data governance, contract compliance, or privacy requests, please contact our legal counsel and data protection officer:
      </p>
      <div class="bg-[#FAFAFA] p-6 rounded-[2px] border border-[#E4E4E7] not-italic">
        <p class="m-0"><strong class="text-[#080707]">RajTech BD Limited</strong></p>
        <p class="m-0">Attention: Legal &amp; Data Protection Officer</p>
        <p class="m-0">Headquarters: House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.</p>
        <p class="m-0">Primary Email: <a href="mailto:info@rajtechbd.com">info@rajtechbd.com</a></p>
        <p class="m-0">Direct Telephone / WhatsApp: <a href="https://wa.me/8801758522846">+8801758522846</a></p>
      </div>

    </div>
  </article>

</main>

<?php
endif;
get_footer();
