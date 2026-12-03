<?php
$page = 'not-found';
$title = 'Page Not Found | Titi Vacation Homes';
$description = 'This page could not be found.';
$path = null;
include __DIR__ . '/../partials/header.php';
?>

	<section class="masthead background-img">
		<div class="section-inner-wrap">
			<hgroup>
				<h1>Page Not Found</h1>
			</hgroup>
		</div>
	</section>

	<section class="features background-solid">
		<div class="section-inner-wrap">
            <h2>Sorry, we couldn't find that page.</h2>
            <p>It may have moved. <a href="/">Return to the home page</a> to see all of our villas.</p>
		</div>
	</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
