import React from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";

const WeddingBanner = ({ wedding }) => {
  return (
      <section className="relative w-full h-[90vh] md:h-screen overflow-hidden">
          {/* Background Image */}
          <img
              src={wedding?.cover_photo || "/images/default-banner.webp"}
              alt="Wedding Banner"
              className="absolute inset-0 w-full h-full object-cover"
          />

          {/* Gradient Overlay */}
          <div className="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>

          {/* Soft vignette */}
          <div className="absolute inset-0 ring-1 ring-black/10"></div>

          {/* Logo */}
          <div className="absolute top-5 left-5 z-20 mx-2">
              <a href="/" target="_blank" rel="noopener noreferrer">
                  <div className="bg-white/70 backdrop-blur-md rounded-xl  shadow-sm">
                      <img
                          src={wedding?.logo || "/logo/logoblack.png"}
                          alt="Eazie Wedding"
                          className="h-12 md:h-14 w-auto object-contain"
                      />
                  </div>
              </a>
          </div>

          {/* Content */}
          <div className="relative z-10 h-full flex items-center justify-center px-6">
              <div className="max-w-3xl text-center">
                  <h1 className="font-playfair text-white text-4xl md:text-6xl font-bold leading-tight drop-shadow-lg">
                      {wedding?.invitation_message || "Welcome to Our Wedding"}
                  </h1>

                  {/* Optional subtitle */}
                  {wedding?.banner_subtitle && (
                      <p className="mt-4 text-white/90 text-lg md:text-xl tracking-wide">
                          {wedding.banner_subtitle}
                      </p>
                  )}

                  {/* Decorative divider */}
                  <div className="mt-6 mx-auto h-px w-24 bg-white/70"></div>
              </div>
          </div>
      </section>
  );
};

export default WeddingBanner;

if (document.getElementById("wedding-banner")) {
    const Index = ReactDOM.createRoot(document.getElementById("wedding-banner")); // ✅ fixed ID
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <WeddingBanner />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
