<?php
/**
 * Footer template: site footer and closing tags.
 *
 * @package Village_Eyecare
 */

?>

<!-- FOOTER -->
<footer class="footer">
	<div class="footer-grid">
		<div class="footer-brand">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/img-01.jpg' ); ?>" alt="<?php esc_attr_e( 'Village Eyecare', 'villageeyecare' ); ?>" style="height:32px;width:auto;filter:brightness(0) invert(1);" />
			<p class="footer-brand-text">Advanced Eye Care, Designer Eyewear &amp; Same-Day Glasses — All Under One Roof. Proudly serving Chicago families for over 50 years.</p>
		</div>

		<div>
			<div class="footer-col-title">Services</div>
			<ul class="footer-links">
				<li><a href="#">Comprehensive Eye Exams</a></li>
				<li><a href="#">Pediatric Eye Exams</a></li>
				<li><a href="#">Contact Lens Exams</a></li>
				<li><a href="#">Dry Eye Treatment</a></li>
				<li><a href="#">Myopia Management</a></li>
				<li><a href="#">Urgent Eye Care</a></li>
			</ul>
		</div>

		<div>
			<div class="footer-col-title">Eyewear</div>
			<ul class="footer-links">
				<li><a href="#">Progressive Lenses</a></li>
				<li><a href="#">Blue Light Protection</a></li>
				<li><a href="#">Prescription Sunglasses</a></li>
				<li><a href="#">Designer Frames</a></li>
				<li><a href="#">Same-Day Glasses</a></li>
			</ul>
		</div>

		<div>
			<div class="footer-col-title">Locations</div>
			<ul class="footer-locations">
				<li><span class="footer-loc-name">University Village</span><br />1116 W. Taylor St. · (312) 829-6173</li>
				<li><span class="footer-loc-name">South Loop</span><br />1243 S. Wabash Ave. · (312) 663-4250</li>
				<li><span class="footer-loc-name">Hyde Park</span><br />1613 E. 55th St. · (773) 363-0202</li>
				<li><span class="footer-loc-name">Wicker Park</span><br />1903 W. Division St. · (773) 697-7370</li>
				<li><span class="footer-loc-name">Edgewater</span><br />6200 N. Clark St. · (773) 743-1221</li>
			</ul>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="footer-copy">© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Village Eyecare. All rights reserved.</div>
		<div class="footer-copy">Chicago, Illinois</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
