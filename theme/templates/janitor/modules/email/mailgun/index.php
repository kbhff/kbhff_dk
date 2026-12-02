<?php
global $module_group_id;
global $module_id;

$module = module()->getModule($module_group_id, $module_id);


include_once("classes/adapters/email/mailgun.class.php");
$module_class = new JanitorMailgun(false);


$connect_values = module()->getConnectValues($module_group_id);

$email_mailgun_api_key = isset($connect_values["api-key"]) ? $connect_values["api-key"] : "";
$email_mailgun_domain = isset($connect_values["domain"]) ? $connect_values["domain"] : "";
$email_mailgun_region = isset($connect_values["region"]) ? $connect_values["region"] : "";

$admin_email = defined("ADMIN_EMAIL") ? ADMIN_EMAIL : "";

?>
<div class="scene module i:module email-mailgun i:emailMailgun">
	<h1>Mailgun</h1>
	<h2>Email</h2>

	<?= HTML()->renderSnippet("snippets/modules/actions-back.php") ?>

	<h3>Module description</h3>
	<?= HTML()->renderSnippet("snippets/modules/panel-info.php", [
		"module" => $module,
	]) ?>
	<?= HTML()->renderSnippet("snippets/modules/panel-version.php", [
		"module" => $module,
	]) ?>


	<div class="settings">
		<h2>Settings</h2>

		<?= $module_class->formStart("modules/updateSettings/email/mailgun", ["class" => "settings labelstyle:inject"]) ?>

			<fieldset>
				<h3>Admin email and API credentials</h3>
				<p>The admin email will receive all system notifications. API credentials are needed to connect to the Mailgun API.</p>
				<?= $module_class->input("ADMIN_EMAIL", ["value" => $admin_email]) ?>
			</fieldset>

			<fieldset>
				<?= $module_class->input("EMAIL_MAILGUN_API_KEY", ["value" => $email_mailgun_api_key]) ?>
				<?= $module_class->input("EMAIL_MAILGUN_DOMAIN", ["value" => $email_mailgun_domain]) ?>
				<?= $module_class->input("EMAIL_MAILGUN_REGION", ["value" => strtoupper($email_mailgun_region)]) ?>
			</fieldset>

			<ul class="actions">
				<?= $module_class->submit("Update settings", array("wrapper" => "li.save", "class" => "primary")) ?>
			</ul>
		<?= $module_class->formEnd() ?>

	</div>

	<?= HTML()->renderSnippet("snippets/modules/panel-upgrade.php", [
		"module" => $module,
	]) ?>
	<?= $HTML->renderSnippet("snippets/modules/panel-uninstall.php",  [
		"module" => $module,
	]) ?>

</div>