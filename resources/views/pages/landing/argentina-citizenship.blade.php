@extends('layouts.landing')

@section('meta_title', 'Argentina Citizenship, Requirements and Application Pathways')
@section('meta_description', 'Learn about Argentina citizenship, eligibility requirements, naturalization and the new investment pathway for qualifying foreign applicants.')

@push('meta')
<link rel="canonical" href="https://ads.saadahsan.com/argentina-citizenship">
<meta property="og:url" content="https://ads.saadahsan.com/argentina-citizenship">
<meta property="og:type" content="website">
<meta property="og:title" content="Argentina Citizenship, Requirements and Application Pathways">
<meta property="og:description" content="Learn about Argentina citizenship, eligibility requirements, naturalization and the new investment pathway for qualifying foreign applicants.">
<meta property="og:site_name" content="Saad Ahsan Residency & Citizenship">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Argentina Citizenship, Requirements and Application Pathways">
<meta name="twitter:description" content="Learn about Argentina citizenship, eligibility requirements, naturalization and the new investment pathway for qualifying foreign applicants.">
<script type="application/ld+json">{"@@context":"https://schema.org","@@type":"WebPage","name":"Argentina Citizenship, Requirements and Application Pathways","description":"Learn about Argentina citizenship, eligibility requirements, naturalization and the new investment pathway for qualifying foreign applicants.","url":"https://ads.saadahsan.com/argentina-citizenship","publisher":{"@@type":"Organization","name":"Saad Ahsan Residency & Citizenship","url":"https://saadahsan.com"}}</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {"@@type":"Question","name":"How can I get Argentina citizenship?","acceptedAnswer":{"@@type":"Answer","text":"Your pathway depends on your circumstances. Foreign nationals may qualify through naturalization or, where applicable, the relevant investment route."}},
    {"@@type":"Question","name":"How long do I need to live in Argentina for naturalization?","acceptedAnswer":{"@@type":"Answer","text":"The standard route generally requires two years of continuous and legal residence immediately before applying."}},
    {"@@type":"Question","name":"Can I obtain citizenship through investment?","acceptedAnswer":{"@@type":"Answer","text":"Qualifying foreign investors may apply under Argentina's investment based citizenship framework."}}
  ]
}
</script>
@endpush

@section('hero')
<x-argentina-styles />

<!-- ===== HERO ===== -->
<section class="arg-hero">
    <div class="container">
        <div class="arg-hero-grid">
            <div class="arg-hero-content">
                <div class="arg-stripes" aria-hidden="true"><span></span><span></span><span></span></div>
                <h1>Argentina Citizenship for Foreign Applicants</h1>
                <h2 class="arg-hero-subtitle">Understanding Your Pathways to Argentine Citizenship</h2>
                <p class="arg-hero-lead">Argentina citizenship provides formal legal recognition as an Argentine citizen and can be acquired through pathways established under the country's citizenship legislation.</p>
                <p class="arg-hero-lead">For foreign nationals, relevant routes include naturalization based on qualifying residence and a newer pathway based on making a relevant investment in Argentina.</p>
            </div>
            <x-landing-form
                source="argentina-citizenship"
                consultancy="argentina-citizenship-by-investment"
                title="Explore Argentina Citizenship Pathways"
            />
        </div>
    </div>
</section>

@endsection

@section('content')

<!-- ===== ARGENTINA CITIZENSHIP BY NATURALIZATION ===== -->
<section class="arg-block">
    <div class="container">
        <div class="arg-block-grid">
            <div class="arg-block-head">
                <div class="arg-block-num" aria-hidden="true">01</div>
                <h3>Argentina Citizenship by Naturalization</h3>
            </div>
            <div class="arg-block-body">
                <p>Foreign nationals aged 18 or older may qualify for naturalization after maintaining continuous and legal residence in Argentina for the two years immediately preceding their application.</p>
                <p>Applicants must also meet applicable documentation, lawful means of support and background requirements.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== ARGENTINA CITIZENSHIP THROUGH INVESTMENT ===== -->
<section class="arg-block arg-block--cream">
    <div class="container">
        <div class="arg-block-grid">
            <div class="arg-block-head">
                <div class="arg-block-num" aria-hidden="true">02</div>
                <h3>Argentina Citizenship Through Investment</h3>
            </div>
            <div class="arg-block-body">
                <p>Argentina's citizenship framework also provides a pathway for foreign nationals who make an investment officially considered relevant.</p>
                <p>This route has no minimum period of residence, but investors must hold legal residence in Argentina before citizenship is granted. It remains subject to investment qualification, government assessment and approval.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== ARGENTINA CITIZENSHIP APPLICATION PROCESS ===== -->
<section class="arg-block">
    <div class="container">
        <div class="arg-block-grid">
            <div class="arg-block-head">
                <div class="arg-block-num" aria-hidden="true">03</div>
                <h3>Argentina Citizenship Application Process</h3>
            </div>
            <div class="arg-block-body">
                <p>The exact process depends on the citizenship route.</p>
                <p>Naturalization applications are handled through the National Directorate of Migration, while investment based applications involve the Citizenship by Investment Programs Agency and subsequent decision by Migration.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section class="arg-faq">
    <div class="container">
        <div class="arg-faq-header">
            <div class="arg-stripes" aria-hidden="true"><span></span><span></span><span></span></div>
            <h3>Argentina Citizenship FAQs</h3>
        </div>
        <div class="arg-faq-list">
            <div class="arg-faq-item faq-item active">
                <div class="arg-faq-question faq-question">How can I get Argentina citizenship?<span class="arg-faq-toggle"></span></div>
                <div class="arg-faq-answer"><div class="arg-faq-answer-inner">Your pathway depends on your circumstances. Foreign nationals may qualify through naturalization or, where applicable, the relevant investment route.</div></div>
            </div>
            <div class="arg-faq-item faq-item">
                <div class="arg-faq-question faq-question">How long do I need to live in Argentina for naturalization?<span class="arg-faq-toggle"></span></div>
                <div class="arg-faq-answer"><div class="arg-faq-answer-inner">The standard route generally requires two years of continuous and legal residence immediately before applying.</div></div>
            </div>
            <div class="arg-faq-item faq-item">
                <div class="arg-faq-question faq-question">Can I obtain citizenship through investment?<span class="arg-faq-toggle"></span></div>
                <div class="arg-faq-answer"><div class="arg-faq-answer-inner">Qualifying foreign investors may apply under Argentina's investment based citizenship framework.</div></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FINAL CTA ===== -->
<section class="arg-final-cta">
    <div class="container">
        <a href="#top" class="btn btn-gold" onclick="document.querySelector('.hero-form input[name=name]').focus();return false;">Explore Argentina Citizenship Pathways</a>
    </div>
</section>

<!-- ===== WhatsApp Float ===== -->
<a href="https://wa.me/+923099992229" target="_blank" class="btn btn-whatsapp whatsapp-float" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>
@endsection
