<?php
/**
 * Front page template: the Village Eyecare landing content.
 *
 * @package Village_Eyecare
 */

get_header();

// Base path for theme images, used throughout this template.
$ve_img = get_template_directory_uri() . '/assets/images/';
?>

<!-- HERO -->
<section class="hero">
	<div class="hero-content">
		<div class="hero-eyebrow">
			<span class="label">Chicago's Premier Eye Care</span>
		</div>

		<h1 class="hero-title">
			Advanced Eye Care,<br />
			<strong>Designer Eyewear</strong> &amp;<br />
			<span class="accent">Same-Day Glasses</span><br />
			<span style="font-weight:300;">— All Under One Roof</span>
		</h1>

		<p class="hero-body">
			Village Eyecare has proudly provided comprehensive eye care to Chicago families for over 50 years. From routine eye exams to advanced specialty care and premium eyewear, our team is dedicated to delivering personalized care using the latest technology.
		</p>

		<div class="hero-actions">
			<a href="#cta" class="btn-primary">
				Book Appointment
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</a>
			<a href="#locations" class="btn-outline">Find a Location</a>
		</div>

		<div class="hero-stats">
			<div class="stat-item">
				<div class="stat-number">50+</div>
				<div class="stat-label">Years of Trusted Care</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">5</div>
				<div class="stat-label">Chicago Locations</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">In-House</div>
				<div class="stat-label">Optical Lab</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">Same-Day</div>
				<div class="stat-label">Glasses Available</div>
			</div>
		</div>
	</div>

	<div class="hero-image">
		<img src="<?php echo esc_url( $ve_img . 'img-02.jpg' ); ?>" alt="Optometrist performing an eye examination" loading="eager" />
		<div class="hero-image-badge">
			<div class="badge-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
					<path d="M12 5c-7.333 0-10 7-10 7s2.667 7 10 7 10-7 10-7-2.667-7-10-7z"/>
					<circle cx="12" cy="12" r="3"/>
				</svg>
			</div>
			<div class="badge-text">
				Advanced Diagnostics
				<span>State-of-the-art technology</span>
			</div>
		</div>
	</div>
</section>


<!-- TRUST BAR -->
<div class="trust-bar">
	<div class="trust-item">
		<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
		20+ Years of Trusted Care
	</div>
	<div class="trust-sep"></div>
	<div class="trust-item">
		<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		5 Chicago Locations
	</div>
	<div class="trust-sep"></div>
	<div class="trust-item">
		<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
		In-House Optical Lab
	</div>
	<div class="trust-sep"></div>
	<div class="trust-item">
		<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
		Same-Day Glasses
	</div>
</div>


<!-- ABOUT -->
<section class="about-section" id="about">
	<div class="about-images">
		<div class="about-img-main">
			<img src="<?php echo esc_url( $ve_img . 'img-03.jpg' ); ?>" alt="Child eye exam" loading="lazy" />
		</div>
		<div class="about-img-secondary">
			<img src="<?php echo esc_url( $ve_img . 'img-04.jpg' ); ?>" alt="Family with glasses" loading="lazy" />
		</div>
		<div class="about-img-accent">
			<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
				<path d="M12 5c-7.333 0-10 7-10 7s2.667 7 10 7 10-7 10-7-2.667-7-10-7z"/>
				<circle cx="12" cy="12" r="3"/>
			</svg>
		</div>
	</div>

	<div class="about-content">
		<div class="label">About Village Eyecare</div>
		<div class="divider-accent"></div>
		<h2 class="section-title">Advanced Eye Care for<br /><strong>the Whole Family</strong></h2>
		<p class="body-text">
			We provide personalized eye care solutions for children, adults, and families using advanced diagnostic technology and modern treatment options tailored to your vision needs and lifestyle.
		</p>
		<p class="body-text">
			With five convenient Chicago locations, experienced doctors, an in-house optical lab, and a curated collection of designer eyewear, Village Eyecare is your destination for complete vision care.
		</p>
		<div class="pill-list">
			<span class="pill">Experienced Doctors</span>
			<span class="pill">Advanced Technology</span>
			<span class="pill">Community Focused</span>
			<span class="pill">All Ages</span>
		</div>
		<div>
			<a href="#cta" class="btn-primary">Book an Appointment</a>
		</div>
	</div>
</section>


<!-- SERVICES -->
<section class="services-section" id="services">
	<div class="section-header">
		<div class="label">What We Offer</div>
		<div class="divider-accent" style="margin: 0 auto;"></div>
		<h2 class="section-title">Comprehensive Eye<br /><strong>Care Services</strong></h2>
		<p class="body-text">Our doctors focus on long-term eye health while ensuring every patient receives attentive, compassionate care.</p>
	</div>

	<div class="services-grid">
		<div class="service-card">
			<div class="service-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l2 2"/></svg>
			</div>
			<div class="service-title">Comprehensive Exams</div>
			<ul class="service-list">
				<li>Comprehensive Eye Exams</li>
				<li>Pediatric Eye Exams</li>
				<li>Contact Lens Exams</li>
				<li>Diabetic Eye Exams</li>
			</ul>
		</div>

		<div class="service-card">
			<div class="service-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5c-7.333 0-10 7-10 7s2.667 7 10 7 10-7 10-7-2.667-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
			</div>
			<div class="service-title">Medical Eye Care</div>
			<ul class="service-list">
				<li>Dry Eye Treatment</li>
				<li>Glaucoma Evaluations</li>
				<li>Myopia Management</li>
				<li>Urgent Eye Care</li>
			</ul>
		</div>

		<div class="service-card">
			<div class="service-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M6.3 6.3a8 8 0 1 0 11.4 0"/><path d="M12 2v4"/></svg>
			</div>
			<div class="service-title">Specialty Contact Lenses</div>
			<ul class="service-list">
				<li>Specialty Contact Lenses</li>
				<li>Keratoconus Management</li>
				<li>Scleral Lenses</li>
				<li>Ortho-K Lenses</li>
			</ul>
		</div>

		<div class="service-card">
			<div class="service-icon">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
			</div>
			<div class="service-title">Advanced Diagnostics</div>
			<ul class="service-list">
				<li>Modern Testing Equipment</li>
				<li>Early Condition Detection</li>
				<li>Personalized Treatment</li>
				<li>Long-Term Monitoring</li>
			</ul>
		</div>
	</div>
</section>


<!-- SPECIALTY CONTACTS -->
<section class="specialty-section" id="specialty">
	<div class="specialty-content">
		<div class="label">Specialty Solutions</div>
		<div class="divider-accent"></div>
		<h2 class="section-title">Specialty Contact Lenses &amp;<br /><strong>Advanced Vision Solutions</strong></h2>
		<p class="body-text">
			Village Eyecare specializes in custom contact lens fittings for patients with complex vision conditions and hard-to-fit eyes. Our doctors are experienced in specialty lens technology designed to improve comfort, clarity, and quality of life.
		</p>

		<div class="two-col-lists">
			<div>
				<div class="list-group-title">We Treat</div>
				<ul class="clean-list">
					<li>Keratoconus</li>
					<li>Dry Eye Syndrome</li>
					<li>High Astigmatism</li>
					<li>Irregular Corneas</li>
					<li>Complex Prescriptions</li>
				</ul>
			</div>
			<div>
				<div class="list-group-title">Lens Options</div>
				<ul class="clean-list">
					<li>Scleral Lenses</li>
					<li>Ortho-K Lenses</li>
					<li>Multifocal Contacts</li>
					<li>Hybrid Contact Lenses</li>
				</ul>
			</div>
		</div>

		<div>
			<a href="#cta" class="btn-primary">Book a Consultation</a>
		</div>
	</div>

	<div class="specialty-image">
		<img src="<?php echo esc_url( $ve_img . 'img-05.jpg' ); ?>" alt="Contact lens application" loading="lazy" />
	</div>
</section>


<!-- EYEWEAR -->
<section class="eyewear-section" id="eyewear">
	<div class="section-header">
		<div class="label">Premium Eyewear</div>
		<div class="divider-accent" style="margin: 0 auto;"></div>
		<h2 class="section-title">Premium Eyewear &amp;<br /><strong>Lens Technology</strong></h2>
		<p class="body-text">Find eyewear that fits your vision, style, and everyday needs. Our optical collections feature designer frames and advanced lens technology for maximum comfort and performance.</p>
	</div>

	<div class="eyewear-layout">
		<div class="eyewear-image">
			<img src="<?php echo esc_url( $ve_img . 'img-06.jpg' ); ?>" alt="Designer eyewear" loading="lazy" />
		</div>

		<div class="eyewear-content">
			<div>
				<div class="list-group-title" style="margin-bottom: 14px;">Featured Brands</div>
				<div class="brand-logos">
					<span class="brand-chip">Gucci</span>
					<span class="brand-chip">Ray-Ban</span>
					<span class="brand-chip">Oakley</span>
					<span class="brand-chip">Maui Jim</span>
					<span class="brand-chip">Versace</span>
					<span class="brand-chip">Coach</span>
				</div>
			</div>

			<div>
				<div class="list-group-title" style="margin-bottom: 14px;">Lens Options</div>
				<ul class="clean-list">
					<li>Progressive Lenses</li>
					<li>Blue Light Protection</li>
					<li>Prescription Sunglasses</li>
					<li>Anti-Reflective Coatings</li>
					<li>High-Index Thin Lenses</li>
					<li>Polarized Lenses</li>
				</ul>
			</div>

			<p class="body-text">Our experienced opticians help you choose the perfect combination of style, comfort, and visual performance.</p>

			<div>
				<a href="#cta" class="btn-outline">Book an Exam</a>
			</div>
		</div>
	</div>
</section>


<!-- IN-HOUSE LAB -->
<section class="lab-section" id="lab">
	<div class="lab-inner">
		<div class="lab-content">
			<div class="label">Our In-House Lab</div>
			<div style="width:40px;height:3px;background:var(--orange);border-radius:2px;"></div>
			<h2 class="section-title">Same-Day Glasses with<br /><strong style="color:white;">Our In-House Lab</strong></h2>
			<p class="body-text">Our on-site optical lab allows us to provide faster service and greater precision for many eyeglass prescriptions. Get the clarity you need — faster and more conveniently.</p>

			<div class="lab-benefits">
				<div class="lab-benefit">
					<div class="lab-benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
					</div>
					<div class="lab-benefit-text">Same-Day Glasses on Select Prescriptions</div>
				</div>
				<div class="lab-benefit">
					<div class="lab-benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
					</div>
					<div class="lab-benefit-text">Faster Turnaround Times</div>
				</div>
				<div class="lab-benefit">
					<div class="lab-benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					</div>
					<div class="lab-benefit-text">Precision Lens Crafting &amp; Quality Control</div>
				</div>
				<div class="lab-benefit">
					<div class="lab-benefit-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 10c-.83 0-1.5-.67-1.5-1.5v-5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5z"/><path d="M20.5 10H19V8.5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/><path d="M9.5 14c.83 0 1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5S8 21.33 8 20.5v-5c0-.83.67-1.5 1.5-1.5z"/><path d="M3.5 14H5v1.5c0 .83-.67 1.5-1.5 1.5S2 16.33 2 15.5 2.67 14 3.5 14z"/><path d="M14 14.5c0-.83.67-1.5 1.5-1.5h5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-5c-.83 0-1.5-.67-1.5-1.5z"/><path d="M15.5 19H14v1.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5z"/><path d="M10 9.5C10 8.67 9.33 8 8.5 8h-5C2.67 8 2 8.67 2 9.5S2.67 11 3.5 11h5c.83 0 1.5-.67 1.5-1.5z"/><path d="M8.5 5H10V3.5C10 2.67 9.33 2 8.5 2S7 2.67 7 3.5 7.67 5 8.5 5z"/></svg>
					</div>
					<div class="lab-benefit-text">Quick Repairs &amp; Adjustments</div>
				</div>
			</div>
		</div>

		<div class="lab-image">
			<img src="<?php echo esc_url( $ve_img . 'img-07.jpg' ); ?>" alt="In-house optical lab" loading="lazy" />
		</div>
	</div>
</section>


<!-- WHY CHOOSE US -->
<section class="why-section" id="why">
	<div class="section-header" style="text-align:left; max-width:100%; margin-bottom:0;">
		<div class="label">Why Village Eyecare</div>
		<div class="divider-accent"></div>
		<h2 class="section-title">Why Patients Choose<br /><strong>Village Eyecare</strong></h2>
	</div>

	<div class="why-grid">
		<div class="why-card">
			<div class="why-card-number">01</div>
			<div class="why-card-title">Experienced Doctors</div>
			<div class="why-card-text">Our skilled optometrists provide personalized care focused on your comfort, vision, and long-term eye health.</div>
		</div>
		<div class="why-card">
			<div class="why-card-number">02</div>
			<div class="why-card-title">Advanced Diagnostic Technology</div>
			<div class="why-card-text">We use modern testing equipment to detect eye conditions earlier and provide more effective treatment.</div>
		</div>
		<div class="why-card">
			<div class="why-card-number">03</div>
			<div class="why-card-title">Specialty Eye Care</div>
			<div class="why-card-text">From dry eye treatment to keratoconus management and myopia control, we offer advanced solutions for complex vision needs.</div>
		</div>
		<div class="why-card">
			<div class="why-card-number">04</div>
			<div class="why-card-title">Designer Eyewear</div>
			<div class="why-card-text">Explore a curated collection of premium eyewear from leading brands around the world.</div>
		</div>
		<div class="why-card">
			<div class="why-card-number">05</div>
			<div class="why-card-title">Community Focused</div>
			<div class="why-card-text">For decades, Village Eyecare has proudly served and supported the Chicago community through education, outreach, and local initiatives.</div>
		</div>
	</div>
</section>


<!-- DOCTORS -->
<section class="doctors-section" id="doctors">
	<div class="section-header">
		<div class="label">Our Team</div>
		<div class="divider-accent" style="margin:0 auto;"></div>
		<h2 class="section-title"><strong>Meet Our Doctors</strong></h2>
		<p class="body-text">Our experienced team is committed to providing exceptional eye care for every stage of life.</p>
	</div>

	<div class="doctors-grid">
		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-08.png' ); ?>" alt="Dr. Satti Sarai" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Satti Sarai</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-09.png' ); ?>" alt="Dr. Mona Sood" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Mona Sood</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-10.png' ); ?>" alt="Dr. Krista Mathson" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Krista Mathson</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-11.png' ); ?>" alt="Dr. Abigail Gonsalves" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Abigail Gonsalves</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-12.png' ); ?>" alt="Dr. Elizabeth Casper" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Elizabeth Casper</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-13.png' ); ?>" alt="Dr. Katje Windel" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Katje Windel</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>

		<div class="doctor-card">
			<div class="doctor-img">
				<img src="<?php echo esc_url( $ve_img . 'img-14.png' ); ?>" alt="Dr. Rachel Lee" loading="lazy" />
			</div>
			<div class="doctor-info">
				<div class="doctor-name">Dr. Rachel Lee</div>
				<div class="doctor-role">Optometrist</div>
			</div>
		</div>
	</div>
</section>


<!-- INSURANCE -->
<section class="insurance-section">
	<div class="insurance-text">
		<div class="label">Insurance &amp; Benefits</div>
		<div class="insurance-title">We Accept Most Major Insurance Plans</div>
		<p class="insurance-body">We accept most major vision and medical insurance plans. Our knowledgeable team helps simplify the process and maximize your benefits for eye exams, medical visits, and eyewear purchases. Contact your nearest Village Eyecare location to verify coverage.</p>
	</div>
	<a href="#locations" class="btn-primary" style="flex-shrink:0;">Find a Location</a>
</section>


<!-- TESTIMONIALS -->
<section class="testimonials-section" id="testimonials">
	<div class="section-header">
		<div class="label">Patient Reviews</div>
		<div class="divider-accent" style="margin:0 auto;"></div>
		<h2 class="section-title">What Our Patients<br /><strong>Are Saying</strong></h2>
	</div>

	<div class="testimonials-grid">
		<div class="testimonial-card">
			<div class="testimonial-stars">
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
			</div>
			<div class="quote-mark">&ldquo;</div>
			<p class="testimonial-text">Excellent service and very professional staff. The doctors take time to explain everything clearly.</p>
		</div>

		<div class="testimonial-card">
			<div class="testimonial-stars">
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
			</div>
			<div class="quote-mark">&ldquo;</div>
			<p class="testimonial-text">Same-day glasses saved me during an emergency. Amazing experience from start to finish.</p>
		</div>

		<div class="testimonial-card">
			<div class="testimonial-stars">
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
			</div>
			<div class="quote-mark">&ldquo;</div>
			<p class="testimonial-text">Village Eyecare always makes the process easy, welcoming, and comfortable.</p>
		</div>

		<div class="testimonial-card">
			<div class="testimonial-stars">
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				<svg class="star" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
			</div>
			<div class="quote-mark">&ldquo;</div>
			<p class="testimonial-text">Great selection of frames and outstanding customer care every visit.</p>
		</div>
	</div>
</section>


<!-- FAQ -->
<section class="faq-section" id="faq">
	<div class="section-header">
		<div class="label">FAQ</div>
		<div class="divider-accent" style="margin:0 auto;"></div>
		<h2 class="section-title">Frequently Asked<br /><strong>Questions</strong></h2>
	</div>

	<div class="faq-inner">
		<div class="faq-item">
			<div class="faq-question">
				How often should I get an eye exam?
				<div class="faq-toggle">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
				</div>
			</div>
			<div class="faq-answer">Most patients should schedule a comprehensive eye exam once a year unless otherwise recommended by their doctor.</div>
		</div>

		<div class="faq-item">
			<div class="faq-question">
				Do you offer same-day glasses?
				<div class="faq-toggle">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
				</div>
			</div>
			<div class="faq-answer">Yes. Our in-house lab allows us to provide same-day glasses for select prescriptions.</div>
		</div>

		<div class="faq-item">
			<div class="faq-question">
				Do you accept insurance?
				<div class="faq-toggle">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
				</div>
			</div>
			<div class="faq-answer">Yes. We accept most major vision and medical insurance plans.</div>
		</div>

		<div class="faq-item">
			<div class="faq-question">
				Do you provide pediatric eye exams?
				<div class="faq-toggle">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
				</div>
			</div>
			<div class="faq-answer">Absolutely. We offer comprehensive eye exams for children of all ages.</div>
		</div>

		<div class="faq-item">
			<div class="faq-question">
				Do you treat dry eye and keratoconus?
				<div class="faq-toggle">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
				</div>
			</div>
			<div class="faq-answer">Yes. We specialize in dry eye treatment, scleral lenses, keratoconus management, and specialty contact lenses.</div>
		</div>
	</div>
</section>


<!-- LOCATIONS -->
<section class="locations-section" id="locations">
	<div class="section-header">
		<div class="label">Visit Us</div>
		<div class="divider-accent" style="margin:0 auto;"></div>
		<h2 class="section-title">Convenient<br /><strong>Chicago Locations</strong></h2>
	</div>

	<div class="locations-grid">
		<div class="location-card">
			<div class="location-img">
				<img src="<?php echo esc_url( $ve_img . 'img-15.jpg' ); ?>" alt="University Village location" loading="lazy" />
			</div>
			<div class="location-info">
				<div class="location-name">University Village</div>
				<div class="location-addr">1116 W. Taylor St.<br />Chicago, IL 60607</div>
				<div class="location-phone">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.53 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					(312) 829-6173
				</div>
			</div>
		</div>

		<div class="location-card">
			<div class="location-img">
				<img src="<?php echo esc_url( $ve_img . 'img-16.jpg' ); ?>" alt="South Loop location" loading="lazy" />
			</div>
			<div class="location-info">
				<div class="location-name">South Loop</div>
				<div class="location-addr">1243 S. Wabash Ave.<br />Chicago, IL 60605</div>
				<div class="location-phone">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.53 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					(312) 663-4250
				</div>
			</div>
		</div>

		<div class="location-card">
			<div class="location-img">
				<img src="<?php echo esc_url( $ve_img . 'img-17.jpg' ); ?>" alt="Hyde Park location" loading="lazy" />
			</div>
			<div class="location-info">
				<div class="location-name">Hyde Park</div>
				<div class="location-addr">1613 E. 55th St.<br />Chicago, IL 60615</div>
				<div class="location-phone">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.53 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					(773) 363-0202
				</div>
			</div>
		</div>

		<div class="location-card">
			<div class="location-img">
				<img src="<?php echo esc_url( $ve_img . 'img-18.jpg' ); ?>" alt="Wicker Park location" loading="lazy" />
			</div>
			<div class="location-info">
				<div class="location-name">Wicker Park</div>
				<div class="location-addr">1903 W. Division St.<br />Chicago, IL 60622</div>
				<div class="location-phone">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.53 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					(773) 697-7370
				</div>
			</div>
		</div>

		<div class="location-card">
			<div class="location-img">
				<img src="<?php echo esc_url( $ve_img . 'img-19.jpg' ); ?>" alt="Edgewater location" loading="lazy" />
			</div>
			<div class="location-info">
				<div class="location-name">Edgewater</div>
				<div class="location-addr">6200 N. Clark St.<br />Chicago, IL 60660</div>
				<div class="location-phone">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.53 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					(773) 743-1221
				</div>
			</div>
		</div>
	</div>
</section>


<!-- CTA BANNER -->
<section class="cta-section" id="cta">
	<div class="cta-inner">
		<div class="label" style="color:var(--orange);">Book Your Eye Exam Today</div>
		<h2 class="cta-title">Experience the<br /><strong>Village Eyecare Difference</strong></h2>
		<p class="cta-body">Experience advanced eye care, premium eyewear, specialty contact lenses, and trusted Chicago optometrists — all under one roof. Schedule your appointment today.</p>
		<div class="cta-actions">
			<a href="#" class="btn-primary">Book Appointment</a>
			<a href="#locations" class="btn-outline-white">Find a Location</a>
		</div>
	</div>
</section>

<?php
get_footer();
