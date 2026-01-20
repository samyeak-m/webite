<?php 
$AdminController = new AdminController();
$fetchcompanyurl = $AdminController->encrypt('fetchCompany');
$fetchabouturl = $AdminController->encrypt('fetchAbout');
?>

<link rel="stylesheet" href="/static/css/aboutus/about.css">
<div class="waw animates show-animation">
    <div class="whoarewe">

        <div class="paragraph">
            
            <h4 class="animate" id="profile_companyname"></h4>
            <div class="message-bio">
                <p class="animate" id="profile_aboutmessage"></p>
            </div>
            <a href="abouts" class="animate">
                <p>Read more </p>
            </a>
        </div>

        <div class="photo">
        <img id="profile_companylogo" loading="lazy" src="" onerror="this.src='/static/img/errorimg.png'; this.alt='Error Logo image';" alt="bar" class="animate">
        </div>

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const aboutRes = await fetch('app/model/dbfetch.php?function=<?php echo $fetchabouturl; ?>');
    const aboutData = await aboutRes.json();
    if (Array.isArray(aboutData) && aboutData.length > 0) {
        const about = aboutData[0];
        document.getElementById('profile_aboutmessage').textContent = about.Aboutus || '';
        
        if (about.about_image) {
            document.getElementById('profile_companylogo').src = about.about_image;
        }
    }

    const companyRes = await fetch('app/model/dbfetch.php?function=<?php echo $fetchcompanyurl; ?>');
    const companyData = await companyRes.json();
    if (Array.isArray(companyData) && companyData.length > 0) {
        const company = companyData[0];
        document.getElementById('profile_companyname').textContent = company.company_name || '';
    }
});
</script>