
<!-- Footer
==================================================-->
<div class="footer uk-section uk-section-dark" style="padding-bottom:20px;">
    <div class="uk-container">

        <div class="uk-grid-large uk-text-center uk-text-left@m" uk-grid>
            <div class="uk-width-auto@m">
                <a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/logo-alt.svg" width="150" /></a>
            </div>
            <div class="uk-width-expand@m">
                <div class="uk-child-width-expand@m" uk-grid>
                    <div>
                        <h3>&nbsp;</h3>
                        <div><strong>Phone:</strong> <a href="tel:352-331-1100" class="uk-link-reset">352-331-1100</a></div>
                        <div><strong>Email:</strong>  <a href="mailto:info@eadvisorcompliance.com" class="uk-link-reset">info@eadvisorcompliance.com</a></div>
                    </div>
                    <div>
                        <h3>Quick Links</h3>
                        <ul class="uk-list">
                            <li><a href="<?php echo home_url(); ?>/about/" class="uk-link-reset">About Us</a></li>
                            <li><a href="<?php echo home_url(); ?>/services/" class="uk-link-reset">Services</a></li>
                            <li><a href="<?php echo home_url(); ?>/contact/" class="uk-link-reset">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="uk-width-auto@m">
                <a href="https://www.linkedin.com/company/eadvisor-compliance-inc./" class="uk-icon-button" uk-icon="icon:linkedin" target="outside"></a>
            </div>
        </div>
        
        <br /><br />
        
        <p class="uk-text-small uk-text-center">&copy; Copyright <?php echo date('Y'); ?> eAdvisor Compliance, Inc. &nbsp;|&nbsp; <a href="<?php echo home_url(); ?>/privacy-policy/" class="uk-link-reset">Privacy Policy</a></p>
        <p class="uk-text-small uk-text-center">Website Designed and Developed by <a href="https://frankelagency.com" class="uk-link-reset" target="outside">Frankel:</a></p>

    </div>
</div>

<?php wp_footer(); ?>


<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/scripts.js"></script>


</body>
</html>