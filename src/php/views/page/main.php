<?php

    require_once("php/helper/meetings.php");

?>

<div class="section">
    <h1 class="title"><?php T::e("CONTENT.MAIN.TITLE"); ?></h1>
    <h2 class="subtitle" style="font-size: 1.3em; color: #666; margin: -0.5em 0 1em 0; font-weight: 500;"><?php T::e("CONTENT.MAIN.SUBTITLE"); ?></h2>
<!--    <blockquote>-->
<!--        <p>--><?php //T::e("CONTENT.MAIN.UNDER_DEVELOPMENT_INFO_TEXT_1"); ?><!--<a href="https://status.swimresults.de/">status.swimresults.de</a>--><?php //T::e("CONTENT.MAIN.UNDER_DEVELOPMENT_INFO_TEXT_2"); ?><!--</p>-->
<!--    </blockquote>-->
    <p><?php T::e("CONTENT.MAIN.INTRO_INFO_TEXT"); ?></p>
    <br>
    <?php echo('<a class="btn nav-tile" href="'.Env::getAppUrl().'">'.T::t("NAV.OPEN_APP_IN_BROWSER_BUTTON").'</a>'); ?>
    <br>

    <a class="store-badge" href="/ios" target="_blank"><img src="images/Download_on_the_App_Store.svg"></a>
    <a class="store-badge" href="/android" target="_blank"><img src="images/Get_It_On_Google_Play.svg"></a>
    <a class="store-badge" href="https://apps.microsoft.com/detail/9p07lpx2xtwc?mode=direct" target="_blank">
        <img src="https://get.microsoft.com/images/de%20dark.svg" width="200"/>
    </a>
    <br>

    <?php
    $current_meeting = MeetingsHelper::getCurrentMeetings();

    if ($current_meeting) {
        echo('<h1>'.T::t("CONTENT.MAIN.INFOS.CURRENT_MEETINGS_TITLE").'</h1>');
        foreach ($current_meeting as $meeting) {
            printMeeting($meeting);
        }
    }
    ?>

    <br>
    <img loading="lazy" src="images/sr_laptop_1.png" class="selection-img img-crop img-crop-right" alt="SwimResults Screenshot Laptop">
</div>

<div class="parallax parallax-1"></div>

<div class="section">
    <?php
    $upcoming_meetings = MeetingsHelper::getUpcomingMeetings();

    if ($upcoming_meetings) {
        echo('<h1>'.T::t("CONTENT.MAIN.INFOS.UPCOMING_MEETINGS_TITLE").'</h1>');
        foreach ($upcoming_meetings as $meeting) {
            printMeeting($meeting);
        }
    }
    ?>

    <a class="section-link-big" href="<?php echo buildLink('meetings'); ?>"><?php T::e("CONTENT.MAIN.INFOS.MEETINGS_LINK_TEXT"); ?></a>
</div>
<div class="section section-2">
    <div class="section-split">
        <div class="section-left">
            <img loading="lazy" src="images/drawings/features.png" alt="SwimResults Features">
        </div>
        <div class="section-right">
            <h1><?php T::e("CONTENT.MAIN.INFOS.FEATURES_TITLE"); ?></h1>
            <p><?php T::e("CONTENT.MAIN.INFOS.FEATURES_INFO_TEXT"); ?></p>
            <a class="section-link-big" href="<?php echo buildLink('features'); ?>"><?php T::e("CONTENT.MAIN.INFOS.FEATURES_LINK_TEXT"); ?></a>
        </div>
    </div>
</div>
<div class="section">
    <div class="section-split section-split-switch">
        <div class="section-left">
            <h1><?php T::e("CONTENT.MAIN.INFOS.BLOG_TITLE"); ?></h1>
            <p><?php T::e("CONTENT.MAIN.INFOS.BLOG_INFO_TEXT"); ?></p>
            <a class="section-link-big" href="<?php echo buildLink('blog'); ?>"><?php T::e("CONTENT.MAIN.INFOS.BLOG_LINK_TEXT"); ?></a>
        </div>
        <div class="section-right">
            <img loading="lazy" src="images/drawings/blog.png" alt="SwimResults Blog">
        </div>
    </div>
</div>

<div class="parallax parallax-4"></div>

<div class="section">
    <div class="section-split">
        <div class="section-left">
            <img loading="lazy" src="images/drawings/organizer.png" alt="SwimResults Organizer">
        </div>
        <div class="section-right">
            <h1><?php T::e("CONTENT.MAIN.INFOS.ORGANIZER_TITLE"); ?></h1>
            <p><?php T::e("CONTENT.MAIN.INFOS.ORGANIZER_INFO_TEXT"); ?></p>
            <a class="section-link-big" href="<?php echo buildLink('article/3-informationen-für-veranstalter'); ?>"><?php T::e("CONTENT.MAIN.INFOS.ORGANIZER_LINK_TEXT"); ?></a>
        </div>
    </div>
</div>
<?php
    // only the numbers that are known
    $values = array_filter([
        "MEETINGS_DESCRIPTION" => MeetingClient::getMeetingCount(),
        "ATHLETES_DESCRIPTION" => AthleteClient::getAthleteCount(),
        "STARTS_DESCRIPTION" => StartClient::getStartCount(),
    ]);
?>
<?php if ($values): ?>
<div class="section section-2">
    <br><br>
    <div class="section-cols">
        <?php foreach ($values as $description => $value): ?>
        <div class="section-col value-info">
            <span class="value"><?php echo($value); ?></span>
            <span class="description"><?php T::e("CONTENT.MAIN.VALUES.".$description); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <br><br>
</div>
<?php endif; ?>
<div class="section">
    <div class="section-split section-split-switch">
        <div class="section-left">
            <h1><?php T::e("CONTENT.MAIN.INFOS.SERVICE_TITLE"); ?></h1>
            <p><?php T::e("CONTENT.MAIN.INFOS.SERVICE_INFO_TEXT"); ?></p>
            <a class="section-link-big" href="<?php echo buildLink('article/4-informationen-für-ergebnisdienste'); ?>"><?php T::e("CONTENT.MAIN.INFOS.SERVICE_LINK_TEXT"); ?></a>
        </div>
        <div class="section-right">
            <img loading="lazy" src="images/drawings/service.png" alt="SwimResults Ergebnisdienst">
        </div>
    </div>
</div>

<div class="parallax parallax-3"></div>

<div class="section">
    <img loading="lazy" src="images/sr_phone_1.png" class="selection-img" alt="SwimResults Screenshot Phone">
    <h1>Links</h1>
    <div class="link-buttons">
        <a href="https://app.swimresults.de/" class="link-button">
            <img loading="lazy" src="images/sr.png" alt="SwimResults - App" class="link-button-icon">
        </a>
        <a href="https://github.com/SwimResults" class="link-button">
            <img loading="lazy" src="images/github.png" alt="GitHub" class="link-button-icon">
        </a>
        <a href="https://wa.me/4981618063784" class="link-button">
            <img loading="lazy" src="images/whatsapp.svg" alt="WhatsApp" class="link-button-icon">
        </a>
        <a href="mailto:kontakt@swimresults.de" class="link-button">
            <img loading="lazy" src="images/mail.png" alt="Mail" class="link-button-icon">
        </a>
    </div>
    <br>
    <h1>Social Media</h1>
    <div class="link-buttons">
        <a href="https://instagram.com/swimresults" class="link-button">
            <img loading="lazy" src="images/instagram.png" alt="Instagram" class="link-button-icon">
        </a>
        <a href="https://twitter.com/SwimResultsDE" class="link-button">
            <img loading="lazy" src="images/twitter.jpg" alt="Twitter / X" class="link-button-icon">
        </a>
        <a href="https://www.youtube.com/channel/UC_QYT7i0fMkxjU5aquqSExQ" class="link-button">
            <img loading="lazy" src="images/youtube.png" alt="YouTube" class="link-button-icon">
        </a>
        <a href="https://www.linkedin.com/company/swimresults" class="link-button">
            <img loading="lazy" src="images/linkedin.png" alt="LinkedIn" class="link-button-icon">
        </a>
    </div>
</div>