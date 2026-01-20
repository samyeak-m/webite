<?php 
$AdminController = new AdminController();
$fetchabouturl = $AdminController->encrypt('fetchAbout');
?>
<link rel="stylesheet" href="/static/css/aboutus/about.css">
<div class="waw animates show-animation">
    <div class="whoarewe">
        <div class="paragraph">
            
            <h4 class="animate" id="profile_proprietorname"></h4>
            <div class="message-bio">
                <p class="animate" id="profile_proprietormessage"></p>
            </div>
            <a href="abouts" class="animate">
                <p>Read more </p>
            </a>
        </div>
        <div class="photo">
            <img id="profile_proprietorphoto" loading="lazy" src="" onerror="this.src='/static/img/errorimg.png'; this.alt='Error Md image';" alt="bar" class="animate">
        </div>

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const response = await fetch('app/model/dbfetch.php?function=<?php echo $fetchabouturl; ?>');
    const aboutData = await response.json();
    if (Array.isArray(aboutData) && aboutData.length > 0) {
        const about = aboutData[0];
        document.getElementById('profile_proprietorname').textContent = about.Proprieter_name || 'Proprietor';
        document.getElementById('profile_proprietormessage').textContent = about.Proprieter_message || '';
        if (about.Proprieter_image) {
            document.getElementById('profile_proprietorphoto').src = about.Proprieter_image;
        }
    }
});
</script>