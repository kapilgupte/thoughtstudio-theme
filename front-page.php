<?php get_header(); $ws = ts_upcoming_workshops(); ?>
<section class="hero"><div class="wrap">
<div class="eyebrow">ThoughtStudio by Himani</div>
<h1>Building emotionally intelligent families.</h1>
<p>Parenting is not just about changing a child's behaviour. It's about understanding the child, understanding ourselves, and responding differently in real life.</p>
<p>ThoughtStudio helps parents understand child development, decode behaviour and build emotionally healthy relationships with their children.</p>
<div class="cta-row"><a class="btn" href="#programmes">Explore Our Programmes</a><a class="btn wa" href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to connect with you.' ) ); ?>">Connect with Himani</a></div>
</div></section>

<section class="alt"><div class="wrap">
<div class="eyebrow">Parenting, understood differently</div>
<h2>A child who doesn't listen isn't necessarily being difficult.</h2>
<p>A child who throws tantrums isn't necessarily being naughty. A child who struggles with change may need more than repeated instructions.</p>
<p>Behind behaviour are developing brains, emotions, unmet needs, individual temperaments and real-life circumstances. At ThoughtStudio, we look beyond the behaviour, because parenting tips make sense only when we consider <strong>child &times; parent &times; real life</strong>.</p>
<p>We help families move from reacting to understanding, and from understanding to meaningful change.</p>
</div></section>

<section id="programmes"><div class="wrap">
<div class="eyebrow">Our signature experiences</div><h2>Programmes</h2>
<div class="grid">
<div class="card"><span class="tag">Parents of children aged 0&ndash;7</span><h3>Decode Your Child</h3>
<p><em>Understand the behaviour. Discover the need. Change the response.</em></p>
<p>Understand your child's developing brain, emotional needs and behaviour, while also recognising your own triggers and parenting patterns.</p>
<ul><li>Understand your child's developmental stages</li><li>Decode tantrums, crying, resistance and challenging behaviour</li><li>Recognise emotional and environmental influences on behaviour</li><li>Understand your triggers and learn co-regulation</li><li>Build boundaries, routines and responses that work in everyday life</li></ul>
<p class="fmt">4 online sessions &middot; 90 minutes each &middot; 2 weekends</p>
<a class="btn" href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to enquire about the next Decode Your Child cohort.' ) ); ?>">Enquire About the Next Cohort</a></div>
<div class="card"><span class="tag">Children aged 7&ndash;10</span><h3>The Human Edge</h3>
<p><em>EQ skills for the AI generation.</em></p>
<p>An interactive emotional intelligence experience. In a world where children grow up alongside artificial intelligence, human skills such as emotional awareness, empathy, communication and resilience matter deeply.</p>
<ul><li>Recognising and understanding emotions</li><li>Expressing feelings and communicating needs</li><li>Managing frustration and disappointment</li><li>Empathy and understanding perspectives</li><li>Navigating friendships and disagreements</li><li>Building confidence and learning from mistakes</li></ul>
<p class="fmt">2-day online experience &middot; 2 hours each day</p>
<a class="btn" href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to enquire about the next Human Edge batch.' ) ); ?>">Enquire About the Next Batch</a></div>
</div></div></section>

<section id="group-sessions" class="alt"><div class="wrap">
<div class="eyebrow">Group sessions</div><h2>Learn together, ask directly</h2>
<p>Online group sessions of up to 2 hours, built around one common topic. You hear Himani, learn alongside other parents and ask your own questions about the problem. A group session is not a consultation; consultations are booked separately.</p>
<div class="grid" style="margin-top:22px">
<div class="card soon"><span class="tag">Dates coming soon</span><h3>Tantrums, defiance and getting your child to listen</h3><p>For parents of children aged 0&ndash;8.</p><a class="btn ghost" href="<?php echo esc_url( ts_wa( 'Hi Himani, please tell me about the next group session for parents of children aged 0-8.' ) ); ?>">Ask about the next session</a></div>
<div class="card soon"><span class="tag">Dates coming soon</span><h3>Anxiety and big emotions</h3><p>For teenagers.</p><a class="btn ghost" href="<?php echo esc_url( ts_wa( 'Hi Himani, please tell me about the next group session for teenagers.' ) ); ?>">Ask about the next session</a></div>
<div class="card soon"><span class="tag">Dates coming soon</span><h3>Parents-to-be</h3><p>For expecting parents and couples trying to conceive.</p><a class="btn ghost" href="<?php echo esc_url( ts_wa( 'Hi Himani, please tell me about the next group session for parents-to-be.' ) ); ?>">Ask about the next session</a></div>
</div></div></section>

<section id="workshops"><div class="wrap">
<div class="eyebrow">Free workshops</div><h2>Upcoming free workshops</h2>
<?php if ( $ws ) : foreach ( $ws as $w ) : $d = get_post_meta( $w->ID, 'ts_date', true ); $t = get_post_meta( $w->ID, 'ts_time', true ); ?>
<div class="ws"><strong><?php echo esc_html( get_the_title( $w ) ); ?></strong><br><span class="sub"><?php echo esc_html( date_i18n( 'l, j F Y', strtotime( $d ) ) ); if ( $t ) { echo ' &middot; ' . esc_html( $t ); } ?></span><br>
<a href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to register for the free workshop: ' . get_the_title( $w ) ) ); ?>">Register on WhatsApp</a></div>
<?php endforeach; else : ?>
<p>Our next free workshop dates will be announced here soon. Message us and we will let you know as soon as registration opens.</p>
<a class="btn wa" href="<?php echo esc_url( ts_wa( 'Hi Himani, please let me know when the next free workshop is.' ) ); ?>">Tell me about the next workshop</a>
<?php endif; ?>
</div></section>

<section id="consultation" class="alt"><div class="wrap">
<div class="eyebrow">One to one</div><h2>Personalised consultation</h2>
<p>A private conversation about your child, your family and what is happening beneath the surface. Consultations are booked separately from group sessions. Message us and we will find the right time.</p>
<a class="btn" href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to book a one-to-one consultation.' ) ); ?>">Book a consultation on WhatsApp</a>
</div></section>

<section><div class="wrap">
<div class="eyebrow">The ThoughtStudio approach</div><h2>See. Understand. Respond. Grow.</h2>
<p>We believe that meaningful change begins with a shift in perspective.</p>
<div class="grid">
<div class="card"><h3>See</h3><p>Observe the child beyond the behaviour.</p></div>
<div class="card"><h3>Understand</h3><p>Explore the developmental, emotional and relational factors behind it.</p></div>
<div class="card"><h3>Respond</h3><p>Choose responses that are thoughtful, realistic and respectful.</p></div>
<div class="card"><h3>Grow</h3><p>Build emotional skills and stronger relationships over time.</p></div>
</div></div></section>

<section class="alt"><div class="wrap meet">
<div class="meet-text">
<div class="eyebrow">Meet Himani Gupte</div><h2>To raise children differently, we must build adults differently.</h2>
<p><strong>Parent&ndash;Child Relationship Consultant &middot; Parenting Educator &middot; Behaviour Therapist</strong></p>
<p>I'm Himani, founder of ThoughtStudio by Himani. With training in child psychology, CBT, emotional intelligence, adolescent counselling and art therapy, I help parents look beyond everyday parenting challenges and understand what is happening beneath the surface. I don't believe in giving parents another set of rules to follow. I believe in changing the perspective through which we see our children, ourselves and our relationships.</p>
<a class="btn ghost" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Read my full story</a>
</div>
<div class="meet-video"><video class="intro" controls preload="metadata" playsinline src="<?php echo esc_url( content_url( '/uploads/2025/01/WhatsApp-Video-2025-01-23-at-8.22.58-PM.mp4#t=0.5' ) ); ?>"></video><p class="sub">A short hello from Himani</p></div>
</div></section>

<section><div class="wrap">
<div class="eyebrow">Who is ThoughtStudio for?</div><h2>This is for you if&hellip;</h2>
<ul>
<li>You want to understand your child's behaviour rather than simply correct it.</li>
<li>You are navigating tantrums, emotional outbursts, resistance and everyday struggles.</li>
<li>You want to build connection without giving up boundaries.</li>
<li>You want to nurture emotional intelligence from childhood.</li>
<li>Your child is ready to develop self-awareness, empathy, communication and confidence.</li>
</ul></div></section>

<section class="alt"><div class="wrap">
<h2>How it works</h2>
<ol class="steps"><li><strong>Message us on WhatsApp</strong><br>Tell us a little about your family and what you are looking for.</li><li><strong>We suggest the right fit</strong><br>A programme, a group session or a consultation.</li><li><strong>Get dates and next steps</strong><br>We confirm everything with you on WhatsApp.</li></ol>
</div></section>

<section><div class="wrap">
<h2>Questions parents ask</h2>
<details><summary>Is this therapy?</summary><p>No. This is practical parent education and coaching. If your child needs clinical support, we will tell you honestly and point you in the right direction.</p></details>
<details><summary>What is the difference between a group session and a consultation?</summary><p>A group session is a shared, topic-based session of up to 2 hours where you can ask questions. A consultation is a private, one-to-one conversation about your own family and is booked separately.</p></details>
<details><summary>Are the sessions online?</summary><p>Yes. Everything is online, so you can join from anywhere.</p></details>
<details><summary>How do I join or register?</summary><p>Message us on WhatsApp. We will share the next dates and how to register.</p></details>
<details><summary>Is what I share kept confidential?</summary><p>Anything you share in a consultation stays between you and Himani. In group sessions, we ask everyone to respect each other's privacy.</p></details>
</div></section>

<section class="band"><div class="wrap">
<h2>Let's build a different kind of childhood.</h2>
<p>You don't need to become a perfect parent. You need a better understanding of your child, a better understanding of yourself, and tools that work in your real life.</p>
<a class="btn wa" href="<?php echo esc_url( ts_wa( 'Hi Himani, I would like to talk about joining a programme.' ) ); ?>">Connect on WhatsApp</a>
</div></section>
<?php get_footer();
