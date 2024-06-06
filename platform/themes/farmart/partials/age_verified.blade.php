<style>
    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 99999;
        background-color: rgba(255, 255, 255, .82);
    }

    .preloader.fade-in {
        display: none;
    }

    .preloader-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: block;
    }

    .preloader-loading::after {
        content: " ";
        display: block;
        border-radius: 50%;
        border-width: 1px;
        border-style: solid;
        animation: lds-dual-ring .5s linear infinite;
        width: 40px;
        height: 40px;
        border-color: var(--primary-color) transparent var(--primary-color) transparent;
    }

    @keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg)
        }

        100% {
            transform: rotate(360deg)
        }
    }

    @-webkit-keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg)
        }

        100% {
            transform: rotate(360deg)
        }
    }

    @-o-keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg)
        }

        100% {
            transform: rotate(360deg)
        }
    }

    @-ms-keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg)
        }

        100% {
            transform: rotate(360deg)
        }
    }
</style>
<div id="age-verification-popup">
    <div class="popup_container">
        <div class="age_image">
            <img src="{{ asset('storage/general/age.png') }}" alt="Image Description">
        </div>
        <div class="age_content">
            <h2 class="text-center">Are you over 21 years of age?</h2>
        </div>
        <div class="d-flex align-items-center justify-content-around w-100" style="gap:30px;">
            <button id="yesBtn">Continue</button>
            <button id="noBtn">No Thank You</button>
        </div>
    </div>
</div>