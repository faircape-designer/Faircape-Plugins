document.addEventListener("DOMContentLoaded", function () {
const button = document.getElementById("faircape-accept");
const banner = document.getElementById("faircape-cookie-banner");

    if(!banner) return;

    function setCookie(name,value,days){

        const date = new Date();

        date.setTime(date.getTime()+(days*24*60*60*1000));

        document.cookie=name+"="+value+"; expires="+date.toUTCString()+"; path=/";

    }

    function getCookie(name){
        const value="; "+document.cookie;
        const parts=value.split("; "+name+"=");
        if(parts.length===2) return parts.pop().split(";").shift();
    }

    if(!getCookie("faircape_cookie_accepted")){

        setTimeout(()=>banner.classList.add("show"),400);

    }

    document.getElementById("faircape-accept").addEventListener("click",function(){
        setCookie("faircape_cookie_accepted","true",faircapeData.cookieDuration);
            if(typeof gtag!=="undefined"){
                gtag('consent','update',{
                    analytics_storage:'granted',
                    ad_storage:'granted',
                    ad_user_data:'granted',
                    ad_personalization:'granted',
                    functionality_storage:'granted',
                    personalization_storage:'granted',
                    security_storage:'granted'
                });
            }

            banner.classList.remove("show");
        });

        document.addEventListener("DOMContentLoaded", function () {

        const button = document.getElementById("faircape-accept");
        const banner = document.getElementById("faircape-cookie-banner");

        if (!banner) return;

        function setCookie(name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            document.cookie = name + "=" + value + "; expires=" + date.toUTCString() + "; path=/";
        }

        function getCookie(name) {
            const value = "; " + document.cookie;
            const parts = value.split("; " + name + "=");
            if (parts.length === 2) return parts.pop().split(";").shift();
        }

        function updateConsentGranted() {
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}

            gtag('consent', 'update', {
                analytics_storage: 'granted',
                ad_storage: 'granted',
                ad_user_data: 'granted',
                ad_personalization: 'granted',
                functionality_storage: 'granted',
                personalization_storage: 'granted',
                security_storage: 'granted'
            });
        }

        // ✅ Apply consent if already accepted
        if (getCookie("faircape_cookie_accepted") === "true") {

            updateConsentGranted();

        } else {
            // Show banner if not accepted
            setTimeout(() => banner.classList.add("show"), 400);
        }

        // ✅ Handle click
        button?.addEventListener("click", function () {

            setCookie("faircape_cookie_accepted", "true", faircapeData.cookieDuration);

            updateConsentGranted();

            banner.classList.remove("show");
        });

        // Styling
        if (button && faircapeData.buttonColor) {
            button.style.backgroundColor = faircapeData.buttonColor;
        }

        if (banner && faircapeData.textColor) {
            banner.style.color = faircapeData.textColor;

            const textElements = banner.querySelectorAll("button");
            textElements.forEach(function (el) {
                el.style.color = faircapeData.textColor;
            });
        }

    });
});