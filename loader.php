<style>
    #loader-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #1a1a1a;
        /* Dark professional theme */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.8s ease;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid rgba(255, 255, 255, 0.1);
        border-top-color: #2eb032;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .loading-text {
        margin-top: 20px;
        color: white;
        font-family: sans-serif;
        letter-spacing: 2px;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

<script src="/main.js" defer></script>
</head>
<div id="loader-wrapper">
    <div class="spinner"></div>
    <div class="loading-text">Preparing your site...</div>
</div>

<script>
    window.addEventListener("load", () => {
        setTimeout(() => {
            const loader = document.getElementById("loader-wrapper");

            // 1. Fade it out visually
            loader.style.opacity = "0";

            // 2. Wait for the fade animation (e.g., 0.5s) then remove it from the "click" path
            setTimeout(() => {
                loader.style.display = "none";
            }, 500);

        }, 1250); // Your 5-second delay
    });
    s
</script>