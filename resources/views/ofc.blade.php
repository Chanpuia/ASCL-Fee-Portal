@extends('layouts.app')
@section('title', 'Optic Fibre Cable — ASCL')

@section('content')

{{-- ── Hero banner ── --}}
<div class="ofc-hero">
    <div class="ofc-hero-badge">ASCL Infrastructure</div>
    <h1 class="ofc-hero-title">Optic Fibre Cable Services</h1>
    <p class="ofc-hero-sub">
        High-speed, high-capacity fibre connectivity across Aizawl —
        powered by Aizawl Smart City Ltd.
    </p>
</div>

{{-- ── About & pricing ── --}}
<div class="ofc-two-col">

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">About the OFC Network</h2>
            <p class="ofc-para">
                ASCL operates an extensive underground and aerial Optic Fibre Cable network
                across Aizawl city. The network uses <strong>24-core single-mode fibre</strong>,
                suitable for high-bandwidth applications including internet backhaul,
                CCTV surveillance, government connectivity, and enterprise leased lines.
            </p>
            <p class="ofc-para">
                The fibre is laid and maintained by ASCL and connects key locations across
                the city to the Integrated Command and Control Centre (ICCC), ensuring
                centralised monitoring and management.
            </p>
            <ul class="ofc-feature-list">
                <li>✔ 24-core single-mode G.652D fibre</li>
                <li>✔ Underground duct and aerial deployment</li>
                <li>✔ Splice-protected at all joints</li>
                <li>✔ Compatible with DWDM and CWDM equipment</li>
                <li>✔ ICCC-managed monitoring</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Pricing</h2>
            <div class="ofc-price-box">
                <span class="ofc-price">₹0.70</span>
                <span class="ofc-price-unit">per metre</span>
            </div>
            <p class="ofc-para" style="margin-top:14px;">
                Charges are calculated based on the total cable length required for your
                connection. Additional charges may apply for civil work, splicing, and
                termination depending on the site.
            </p>

            <h3 class="ofc-section-label">Estimate Your Cost</h3>
            <div class="ofc-calc">
                <div class="ofc-calc-row">
                    <label for="ofcMeters">Cable length (metres)</label>
                    <input type="number" id="ofcMeters" min="1" placeholder="e.g. 500"
                           oninput="calcOfc()" class="form-control">
                </div>
                <div class="ofc-calc-result" id="ofcResult" style="display:none;">
                    Estimated cost: <strong id="ofcCost"></strong>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Network diagram ── --}}
<div class="card" style="margin-top:24px;">
    <div class="card-body">
        <h2 class="card-title">Network Diagram</h2>
        <p class="ofc-para" style="margin-bottom:16px;">
            The diagram below illustrates the OFC topology connecting key nodes across
            Aizawl to the ICCC hub.
        </p>
        {{-- Replace the src below with your actual diagram image path --}}
        <div class="ofc-diagram-placeholder">
            <img src="{{ asset('images/ofc-network-diagram.png') }}"
                 alt="OFC Network Diagram"
                 class="ofc-diagram-img"
                 onerror="this.style.display='none';document.getElementById('ofc-diagram-fallback').style.display='flex';">
            <div id="ofc-diagram-fallback" class="ofc-diagram-fallback" style="display:none;">
                <div>
                    <div style="font-size:2.5rem;margin-bottom:10px;">🗺️</div>
                    <p style="font-weight:600;margin-bottom:4px;">Network Diagram</p>
                    <p style="font-size:.85rem;color:var(--muted);">
                        Place your diagram at<br>
                        <code>public/images/ofc-network-diagram.png</code>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Contact ── --}}
<div class="card" style="margin-top:24px;margin-bottom:8px;">
    <div class="card-body">
        <h2 class="card-title">Get in Touch</h2>
        <p class="ofc-para">
            Interested in leasing OFC capacity or have an enquiry? Contact our technical
            team directly.
        </p>
        <div class="ofc-contacts">
            <div class="ofc-contact-card">
                <div>
                    <div class="ofc-contact-name">Er. John Doe</div>
                    <div class="ofc-contact-role">OFC Network Manager</div>
                    <a href="tel:+913892123456" class="ofc-contact-detail">+91 389 212 3456</a>
                    <a href="mailto:ofc@aizawlsmartcity.com" class="ofc-contact-detail">ofc@aizawlsmartcity.com</a>
                </div>
            </div>
            <div class="ofc-contact-card">
                <div>
                    <div class="ofc-contact-name">ASCL Technical Division</div>
                    <div class="ofc-contact-role">General Enquiries</div>
                    <a href="tel:+913892654321" class="ofc-contact-detail">+91 389 265 4321</a>
                    <a href="mailto:info@aizawlsmartcity.com" class="ofc-contact-detail"> info@aizawlsmartcity.com</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calcOfc() {
    const meters = parseFloat(document.getElementById('ofcMeters').value);
    const result = document.getElementById('ofcResult');
    const cost   = document.getElementById('ofcCost');
    if (!isNaN(meters) && meters > 0) {
        const total = (meters * 0.70).toLocaleString('en-IN', {
            style: 'currency', currency: 'INR', minimumFractionDigits: 2
        });
        cost.textContent = total;
        result.style.display = 'block';
    } else {
        result.style.display = 'none';
    }
}
</script>

@endsection