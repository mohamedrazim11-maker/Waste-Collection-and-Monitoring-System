window.addEventListener("load", () => {
    setTimeout(() => {
        const loader = document.getElementById("loader-wrapper");
        
        // 1. Fade it out visually
        loader.style.opacity = "0";
        
        // 2. Wait for the fade animation (e.g., 0.5s) then remove it from the "click" path
        setTimeout(() => {
            loader.style.display = "none"; 
        }, 500);
        
    }, 3000); // Your 5-second delay
});