<!-- Header
================================================== -->
<div class="header uk-section-dark" id="top">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>

			<div class="uk-width-expand">
				<a href="/demo/"><img src="images/logo.svg" class="logo" /></a>
			</div>

			<div class="uk-width-auto">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<ul class="uk-navbar-nav">
							<li <?php if($page=='about'): echo 'class="active"'; endif; ?>><a href="/demo/about">About</a></li>
							<li <?php if($page=='services'): echo 'class="active"'; endif; ?>><a href="/demo/services">Services</a></li>
							<li <?php if($page=='contact'): echo 'class="active"'; endif; ?>><a href="/demo/contact">Contact</a></li>
						</ul>
					</div>
				</nav>
			</div>

		</div>

	</div><!-- container -->
</div>