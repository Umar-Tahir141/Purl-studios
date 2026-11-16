{{-- Body of /blog/how-to-start-a-clothing-brand. Client copy; the FAQ block is
     rendered by blog/show.blade.php from config/blog.php. --}}
<p class="post-lead">Most beginners build a <a href="{{ route('blog.show', 'how-to-start-a-clothing-brand') }}">clothing brand</a> backwards. They design a logo, buy inventory, and only then ask who will buy it. This guide fixes the order.</p>

<p>To start a clothing brand, you need to do ten things in the right order: pick a specific customer, choose one hero product, decide how it will be made (print-on-demand, blanks, or private-label manufacturing), calculate your unit economics, write a one-page business plan, find a supplier, order samples, set your price, launch to a small warm audience, and use your first sales data to plan the next drop.</p>

<p><strong>Quick facts for planning:</strong></p>
<ul class="post-list">
    <li><strong>Fastest, cheapest start:</strong> print-on-demand (POD), often a few hundred dollars, but with thinner margins.</li>
    <li><strong>Best balance of control and risk:</strong> blank apparel or low-MOQ private label, typically a few thousand dollars.</li>
    <li><strong>Most control, most capital:</strong> custom cut-and-sew manufacturing, often $10,000 or more before the first sale.</li>
    <li><strong>Typical timeline:</strong> 4 to 6 months from idea to first sales for custom products, a few weeks for POD.</li>
    <li><strong>The golden rule:</strong> never place a bulk order from a digital mockup. Always approve a physical sample first.</li>
</ul>

<div role="navigation" class="post-toc" aria-labelledby="toc-title">
    <p class="post-toc-title" id="toc-title">In this guide</p>
    <ol>
        <li><a href="#step-1">Step 1: Define your customer and your gap</a></li>
        <li><a href="#step-2">Step 2: Choose one hero product</a></li>
        <li><a href="#step-3">Step 3: Pick your production model</a></li>
        <li><a href="#step-4">Step 4: Calculate your real startup costs</a></li>
        <li><a href="#step-5">Step 5: Write a one-page business plan</a></li>
        <li><a href="#step-6">Step 6: Set up your legal and business basics</a></li>
        <li><a href="#step-7">Step 7: Build your brand identity</a></li>
        <li><a href="#step-8">Step 8: Create a tech pack, find a supplier and approve samples</a></li>
        <li><a href="#step-9">Step 9: Launch small to a warm audience</a></li>
        <li><a href="#step-10">Step 10: Learn from your first drop, then scale</a></li>
        <li><a href="#common-mistakes">7 common mistakes that sink new clothing brands</a></li>
        <li><a href="#checklist">Your clothing brand launch checklist</a></li>
        <li><a href="#faq">FAQ</a></li>
    </ol>
</div>

<h2 id="step-1">Step 1: Define Your Customer and Your Gap</h2>
<p>A clothing brand that sells to "everyone" convinces no one. Write one sentence that finishes this line: "We make [product] for [specific person] who [specific need or belief]."</p>
<p>Good examples are narrow: oversized heavyweight tees for skaters aged 18 to 28, modest activewear for women who train in hijab, or workwear for tradespeople who are tired of boxy fits.</p>
<p>To validate the gap without a research budget:</p>
<ol class="post-steps">
    <li><strong>Read one-star and three-star reviews</strong> of the three closest competitors. Repeated complaints about fit, fabric or price are real signals.</li>
    <li><strong>Check who follows and comments</strong> on competitor accounts, and what they ask for.</li>
    <li><strong>Compare search demand</strong> in Google Trends for your product terms.</li>
    <li><strong>Browse niche subreddits and TikTok comments</strong> for unmet requests.</li>
</ol>
<p>One viral post proves nothing. The same complaint appearing twenty times does.</p>

<h2 id="step-2">Step 2: Choose One Hero Product</h2>
<p>Your first launch should revolve around a single product that expresses your brand clearly: a heavyweight tee, a boxy <a href="{{ route('blog.show', 'best-hoodies-styles-guide') }}">hoodie</a>, a matching <a href="{{ route('blog.show', 'activewear-sets-how-to-pick') }}">set</a>. A hero product keeps sampling costs down, gives your content one clear focus, and makes sales data readable. If you launch 20 styles and three sell, you will not know why.</p>
<p>Choose your price point before your product. A $150 hoodie makes a promise about fabric, fit, packaging and photography. A $35 tee makes a different one. Every decision downstream follows from that promise.</p>
<p><strong>Fabric matters more than your logo.</strong> Check these before committing:</p>
<ul class="post-list">
    <li><strong>Weight (GSM):</strong> around 180 to 220 GSM suits an everyday tee, 280 to 320 GSM feels heavyweight, and hoodies for a premium look often sit at 400 GSM or more. Heavier is not automatically better; match weight to the garment.</li>
    <li><strong>Fabric type:</strong> cotton jersey, French terry, fleece, or a blend. Blends such as CVC (cotton-rich) or TC (polyester-rich) behave differently in price, shrinkage and softness.</li>
    <li><strong>Shrinkage and finishing:</strong> ask whether the fabric is pre-shrunk and what the shrinkage tolerance is.</li>
    <li><strong>Decoration compatibility:</strong> confirm the fabric works with screen print, DTF, DTG or embroidery.</li>
</ul>

<figure class="post-figure">
    <img src="{{ asset('images/how-to-start-a-clothing-brand.webp') }}"
         alt="A folded navy sweatshirt beside a flat-sketch tech pack, fabric swatches, a laptop and a cup of coffee on a marble desk."
         width="1536" height="1024" loading="lazy" decoding="async">
</figure>

<h2 id="step-3">Step 3: Pick Your Production Model</h2>
<p>This is the most expensive decision you will make, so compare the options honestly.</p>
<div class="post-table-wrap" role="region" aria-label="Clothing production models compared" tabindex="0">
    <table class="post-table">
        <thead>
            <tr><th scope="col">Model</th><th scope="col">How it works</th><th scope="col">Typical upfront cost</th><th scope="col">Typical margin</th><th scope="col">Control</th><th scope="col">Best for</th></tr>
        </thead>
        <tbody>
            <tr><th scope="row">Print-on-demand</th><td>Printed and shipped only when someone orders</td><td>Very low</td><td>Lower</td><td>Low to medium</td><td>Testing designs fast</td></tr>
            <tr><th scope="row">Dropshipping</th><td>A third party sells and ships existing products</td><td>Very low</td><td>Lowest</td><td>Very low</td><td>Not recommended for a real brand</td></tr>
            <tr><th scope="row">Blank apparel (white label)</th><td>You buy unbranded garments and add your labels and decoration</td><td>Low to medium</td><td>Medium to high</td><td>Medium</td><td>Fast, credible first launch</td></tr>
            <tr><th scope="row">Private label / OEM manufacturing</th><td>A factory makes your design to your tech pack</td><td>Medium to high</td><td>High</td><td>High</td><td>Founders with validated demand</td></tr>
            <tr><th scope="row">In-house production</th><td>You cut and sew yourself</td><td>Medium</td><td>Varies</td><td>Total</td><td>Craft and made-to-order brands</td></tr>
        </tbody>
    </table>
</div>
<p>How to choose: if you have no audience and no capital, start with POD or blanks to test demand. If you already have buyers, a clear design and $5,000 or more, go to a low-MOQ manufacturer. Many successful brands start with blanks, then move to private label once a product proves itself.</p>
<p>A note on minimum order quantities (MOQs): these vary enormously. Some large factories ask for thousands of pieces per style, while others built for startups start much lower. For example, <a href="{{ route('home') }}">Purl Studios</a>, an apparel manufacturing platform that connects independent brands and startups with vetted ethical factories, advertises MOQs from 50 pieces per style. Always get the MOQ, price tiers, sampling terms and lead time in writing from every supplier you consider.</p>

<h2 id="step-4">Step 4: Calculate Your Real Startup Costs</h2>
<p>Founders rarely run out of money because the product was too expensive. They run out because they spent everything on the product and had nothing left for photography, packaging and marketing.</p>
<p>Budget for each of these:</p>
<ul class="post-list">
    <li><strong>Business setup:</strong> registration, licences, a business bank account, and a domain.</li>
    <li><strong>Design and tech pack:</strong> technical drawings, measurements and construction details.</li>
    <li><strong>Samples:</strong> typically several rounds, each with its own cost and shipping.</li>
    <li><strong>First production run:</strong> your largest line item.</li>
    <li><strong>Labels and packaging:</strong> woven labels, hang tags, mailers, tissue, stickers.</li>
    <li><strong>Photography and video:</strong> at least one proper shoot beyond mockups.</li>
    <li><strong>Store and software:</strong> your ecommerce platform, apps, and email tool.</li>
    <li><strong>Marketing:</strong> launch ads, creator seeding, giveaways.</li>
    <li><strong>Shipping, duties and returns:</strong> especially for imported goods.</li>
    <li><strong>Cash buffer:</strong> a few months of running costs.</li>
</ul>
<p>Costs vary widely by product, country and quantity, so build your own spreadsheet from real supplier quotes rather than trusting a single blog's "average."</p>

<h2 id="step-5">Step 5: Write a One-Page Business Plan</h2>
<p>You do not need a 40-page document. You need clear answers to six questions:</p>
<ol class="post-steps">
    <li><strong>Who is the customer and what is the product?</strong> One paragraph.</li>
    <li><strong>What is unit economics?</strong> See the worked example below.</li>
    <li><strong>What is the break-even number?</strong> Launch costs divided by profit per unit.</li>
    <li><strong>How will you reach the first 100 buyers?</strong> Name three specific channels, not "social media."</li>
    <li><strong>What do the first 90 days look like?</strong> Month 1: finalise product and samples. Month 2: pre-launch and waitlist. Month 3: launch, sell, learn.</li>
    <li><strong>What does success look like at six months?</strong> Choose one metric, such as sell-through rate or repeat purchase rate.</li>
</ol>
<p>If you will seek a loan or investor, the <a href="https://www.sba.gov/business-guide/plan-your-business/write-your-business-plan" target="_blank" rel="noopener">US Small Business Administration</a> offers free planning guidance.</p>

<h3>Worked Example: Unit Economics for a Hoodie</h3>
<p>These numbers are illustrative, not quotes. Replace them with your own.</p>
<div class="post-table-wrap" role="region" aria-label="Worked example unit economics for a hoodie" tabindex="0">
    <table class="post-table">
        <thead>
            <tr><th scope="col">Item</th><th scope="col">Cost per unit</th></tr>
        </thead>
        <tbody>
            <tr><th scope="row">Garment (manufactured)</th><td>$14.00</td></tr>
            <tr><th scope="row">Decoration (embroidery or print)</th><td>$3.00</td></tr>
            <tr><th scope="row">Labels and packaging</th><td>$2.00</td></tr>
            <tr><th scope="row">Freight, duty and handling</th><td>$3.00</td></tr>
            <tr><th scope="row">Landed cost</th><td>$22.00</td></tr>
            <tr><th scope="row">Outbound shipping and mailer</th><td>$5.00</td></tr>
            <tr><th scope="row">Payment processing (about 3%)</th><td>$2.10</td></tr>
            <tr><th scope="row">Total cost to deliver</th><td>$29.10</td></tr>
        </tbody>
    </table>
</div>
<p>At a retail price of $70, gross profit is $40.90 per hoodie, a gross margin of about 58%. If your launch fixed costs (samples, photography, setup, ads) are $5,000, your break-even is roughly 123 hoodies ($5,000 ÷ $40.90). If your audience is 200 people, your plan is realistic. If it is 20, adjust before you spend.</p>
<p>Pricing rule of thumb: many apparel brands price at roughly 2.5 to 3.5 times landed cost, then check the result against what the market and their positioning will bear. Build wholesale pricing into your model from the start, because wholesale prices are significantly lower than retail.</p>

<h2 id="step-6">Step 6: Set Up Your Legal and Business Basics</h2>
<p>Rules vary by country and state, so confirm locally, but most founders need to cover:</p>
<ul class="post-list">
    <li><strong>Business structure:</strong> sole proprietorship, LLC, or corporation in the US, or the local equivalent elsewhere. An LLC is not required in every country.</li>
    <li><strong>Tax registration:</strong> in the US, a free EIN from the <a href="https://www.irs.gov/businesses/small-businesses-self-employed/apply-for-an-employer-identification-number-ein-online" target="_blank" rel="noopener">IRS</a> and a check on state sales tax permits.</li>
    <li><strong>Trademark and name check:</strong> search trademark databases and domain and social handle availability before you print a single label.</li>
    <li><strong>Product labelling:</strong> in the US, textile products generally need fibre content, country of origin, care instructions, and manufacturer or dealer identity. The <a href="https://www.ftc.gov/business-guidance/resources/threading-your-way-through-labeling-requirements-under-textile-wool-fur-acts" target="_blank" rel="noopener">Federal Trade Commission</a> explains the rules.</li>
    <li><strong>Children's wear:</strong> requires additional safety testing and tracking labels in the US (CPSIA).</li>
    <li><strong>Artwork rights:</strong> only print designs you own or are licensed to use. Borrowed logos, characters and lyrics can get listings removed.</li>
</ul>

<h2 id="step-7">Step 7: Build Your Brand Identity</h2>
<p>Brand identity is the feeling customers get, not only a logo. Build it in this order:</p>
<ol class="post-steps">
    <li><strong>Positioning statement:</strong> who you serve and why you are different, in one paragraph.</li>
    <li><strong>Name:</strong> short, easy to spell, available as a domain and handle, and flexible enough for future products.</li>
    <li><strong>Mission and story:</strong> keep both honest and brief. Use the story on your About page, product pages and packaging.</li>
    <li><strong>Visual system:</strong> logo, two or three colours, one or two typefaces, and a photography style. Keep it consistent everywhere.</li>
    <li><strong>Mobile first:</strong> over half of web traffic worldwide comes from phones, so check everything on a phone screen.</li>
</ol>

<h2 id="step-8">Step 8: Create a Tech Pack, Find a Supplier and Approve Samples</h2>
<h3>Prepare a tech pack</h3>
<p>A <a href="{{ route('blog.show', 'fashion-tech-pack-guide') }}">tech pack</a> is the instruction manual your factory builds from. It typically includes technical sketches, measurements and tolerances, fabric and trim specifications, stitching details, label and packaging placement, colour references and artwork files. A vague tech pack is the number one cause of wrong samples and expensive delays.</p>

<figure class="post-figure">
    <img src="{{ asset('images/clothing-tech-pack-example.webp') }}"
         alt="Flat-lay tech pack with front and back flat sketches of a crewneck sweatshirt, construction detail call-outs, a navy fabric swatch, colour swatches, spec and grading tables, a notebook, pen and ruler on a white surface."
         width="1536" height="1024" loading="lazy" decoding="async">
</figure>

<h3>Find and vet suppliers</h3>
<p>Contact at least five suppliers and compare them on the same questions:</p>
<ul class="post-list">
    <li>What is the MOQ per style and per colour?</li>
    <li>What are the price tiers at 50, 100, 300 and 500 pieces?</li>
    <li>What does each sample cost, and how many revision rounds are included?</li>
    <li>What are the lead times for sampling and for bulk production?</li>
    <li>Can they add your labels, hang tags and packaging?</li>
    <li>What certifications do they hold (for example OEKO-TEX, ISO, or social compliance audits)?</li>
    <li>What deposit is required, and what happens if finished goods arrive wrong?</li>
    <li>How fast and clearly do they answer? Slow replies before you pay will be slower after.</li>
</ul>
<p>Beyond Pakistan, Portugal, Turkey, China, Bangladesh and Vietnam, the US domestic market is a valid option for premium or fast-turnaround brands, at a higher cost per unit. Factories in Pakistan, a major global cotton and knitwear producer, often compete on price and are an established choice for brands selling into the US and Europe.</p>

<h3>Approve samples properly</h3>
<p>Check every sample for fit and measurements, fabric weight and feel, stitching and construction, print or embroidery placement, colour accuracy, and how the garment looks after washing. Photograph it from several angles and send annotated corrections to the factory. Repeat until the sample matches your intent. Never approve bulk from a mockup.</p>

<h2 id="step-9">Step 9: Launch Small to a Warm Audience</h2>
<p>You do not need 20,000 followers. You need a few hundred people who have actively raised their hand.</p>
<p><strong>Four weeks before launch:</strong></p>
<ul class="post-list">
    <li>Open an early-access email list and ask for sign-ups in every post.</li>
    <li>Show fabric close-ups, sample revisions and behind-the-scenes content.</li>
    <li>Seed product to three to five creators in your exact niche. An engaged creator with 8,000 relevant followers often beats a huge but unrelated account.</li>
</ul>
<p><strong>Launch week:</strong></p>
<ul class="post-list">
    <li>Email your list first, then post everywhere at the same time.</li>
    <li>Use a clear reason to act now, such as a limited first drop or launch window.</li>
    <li>Reply to every comment and message personally.</li>
</ul>
<p><strong>Where to sell:</strong> your own store on Shopify, WooCommerce or similar gives you the most control. Marketplaces such as Etsy or Amazon add reach but less branding control. Pop-up markets are a cheap way to see how people react to the physical product.</p>
<p>Make every product page answer buying questions: size chart and fit notes, fabric composition, care instructions, multiple photos, delivery estimate, and a clear returns policy.</p>

<h2 id="step-10">Step 10: Learn From Your First Drop, Then Scale</h2>
<p>The first drop is not the goal. It is data. Before you reorder, review:</p>
<ul class="post-list">
    <li><strong>What sold, and in which size and colour</strong> (sell-through rate by SKU).</li>
    <li><strong>Your real unit economics,</strong> including returns, shipping and unsold stock.</li>
    <li><strong>Why did people buy:</strong> message ten buyers and ask one question, "What made you decide to buy?"</li>
    <li><strong>Repeat purchase signals:</strong> did anyone buy twice or ask about the next drop?</li>
    <li><strong>Return reasons:</strong> fit complaints may mean your size chart or grading needs work.</li>
</ul>
<p>Plan your second production order after you have sold roughly half or more of the first run, and base it on what customers actually bought, not your personal favourite.</p>

<h2 id="common-mistakes">7 Common Mistakes That Sink New Clothing Brands</h2>
<ol class="post-steps">
    <li>Launching 20 styles instead of one hero product.</li>
    <li>Choosing a supplier on price alone.</li>
    <li>Approving production without a physical sample.</li>
    <li>Spending the entire budget on inventory and nothing on photography or marketing.</li>
    <li>Forgetting shipping, duties, returns and payment fees in the margin calculation.</li>
    <li>Waiting for a big following instead of building a small, warm list.</li>
    <li>Scaling the second order before reading the first drop's data.</li>
</ol>

<h2 id="checklist">Your Clothing Brand Launch Checklist</h2>
<ul class="post-list">
    <li>One-sentence positioning and a defined customer</li>
    <li>Hero product and price point chosen</li>
    <li>Production model chosen and at least five suppliers compared</li>
    <li>Tech pack complete</li>
    <li>Samples approved in person</li>
    <li>Unit economics and break-even calculated</li>
    <li>Business registered, name and trademark checked</li>
    <li>Compliant labels ordered</li>
    <li>Store live with complete product pages</li>
    <li>Email list open and creators seeded</li>
    <li>Launch date set</li>
    <li>Plan to review first-drop data before reordering</li>
</ul>

<h2 id="ready-to-start">Ready to Make Your First Samples?</h2>
<p>If you are ready to move from idea to physical product, Purl Studios is an end-to-end apparel manufacturing platform connecting independent brands and startups with vetted ethical factories in Pakistan, shipping globally, with MOQs from 50 pieces per style.</p>
<p>New to the process? Start with the <a href="{{ route('blog.show', 'fashion-tech-pack-guide') }}">Purl Studios guide to what a tech pack is</a>, then log in to your <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" data-turbo="false">client dashboard</a> or <a href="{{ url('/gallery') }}">explore the collections</a> to request your first quote.</p>
</blade>