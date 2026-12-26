<?php
$srmReleases = "https://github.com/SwimResults/ManagerApplication/releases/latest/download/";

// text and screenshot of one section; the screenshot opens in full size
function srmSection(string $key, string $image, bool $imageLeft): void {
    $alt = htmlspecialchars(T::t("CONTENT.SRM." . $key . "_TITLE"), ENT_QUOTES);
    ?>
    <div class="section srm-section<?php echo $imageLeft ? "" : " section-2"; ?>">
        <div class="srm-split<?php echo $imageLeft ? " srm-split-left" : ""; ?>">
            <div class="srm-text">
                <h1><?php T::e("CONTENT.SRM." . $key . "_TITLE"); ?></h1>
                <p><?php T::e("CONTENT.SRM." . $key . "_INFO_TEXT"); ?></p>
            </div>
            <a class="srm-image" href="images/srm/<?php echo $image; ?>" target="_blank" rel="noopener"><img loading="lazy" src="images/srm/<?php echo $image; ?>" alt="<?php echo $alt; ?>"></a>
        </div>
    </div>
    <?php
}
?>
<div class="section srm-section">
    <div class="srm-intro">
        <p><?php T::e("CONTENT.SRM.INTRO_INFO_TEXT"); ?></p>
        <div class="srm-downloads">
            <a class="btn" href="<?php echo $srmReleases; ?>SwimResultsManager-Setup.exe"><?php T::e("CONTENT.SRM.DOWNLOAD_WINDOWS"); ?></a>
            <a class="btn" href="<?php echo $srmReleases; ?>SwimResultsManager-mac.dmg"><?php T::e("CONTENT.SRM.DOWNLOAD_MAC"); ?></a>
        </div>
        <p class="srm-download-info"><?php T::e("CONTENT.SRM.DOWNLOAD_INFO_TEXT"); ?></p>
        <a class="srm-image" href="images/srm/srm_overview.png" target="_blank" rel="noopener"><img src="images/srm/srm_overview.png" alt="SwimResults Manager"></a>
    </div>
</div>
<?php
srmSection("LIVE_TIMING", "srm_omega_ares.png", false);
srmSection("MANUAL", "srm_manual.png", true);
srmSection("DISPLAY", "srm_display.png", false);
srmSection("IMPORT", "srm_import.png", true);
srmSection("LINEUP", "srm_lineup.png", false);
srmSection("MEETING", "srm_meeting.png", true);
