// Popup functionality for "Brand" Button
const brandButton = document.getElementById("brandButton"); // Button to open the Brand popup
const brandPopupForm = document.getElementById("popupForm"); // Brand popup form
const closeBrandPopup = document.getElementById("closePopup"); // Close button for Brand popup

// Open the Brand popup
if (brandButton && brandPopupForm && closeBrandPopup) {
  brandButton.onclick = function () {
    brandPopupForm.style.display = "block";
  };

  // Close the Brand popup on clicking close button
  closeBrandPopup.onclick = function () {
    brandPopupForm.style.display = "none";
  };

  // Close the Brand popup when clicking outside
  window.onclick = function (event) {
    if (event.target === brandPopupForm) {
      brandPopupForm.style.display = "none";
    }
  };
}

// Popup functionality for "Influencer" Button
const influencerPopupForm = document.getElementById("popup-form"); // Influencer popup form
const openInfluencerPopup = document.getElementById("open-popup"); // Button to open Influencer popup
const closeInfluencerPopup = document.getElementById("close-popup"); // Close button for Influencer popup

// Open the Influencer popup
if (openInfluencerPopup && influencerPopupForm && closeInfluencerPopup) {
  openInfluencerPopup.addEventListener("click", () => {
    influencerPopupForm.style.display = "block";
  });

  // Close the Influencer popup on clicking close button
  closeInfluencerPopup.addEventListener("click", () => {
    influencerPopupForm.style.display = "none";
  });

  // Close the Influencer popup when clicking outside
  window.addEventListener("click", (event) => {
    if (event.target === influencerPopupForm) {
      influencerPopupForm.style.display = "none";
    }
  });
}
