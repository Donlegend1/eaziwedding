import React from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";

const WeddingBanner = ({ wedding }) => {
  return (
    <section className="relative w-full h-screen mb-10">
      {/* Banner Image */}
      <img
        src={wedding?.cover_photo || "/images/default-banner.webp"}
        alt="Wedding Banner"
        className="absolute inset-0 w-full h-full object-cover z-0"
      />

      {/* Transparent Logo (top-left) */}
      <div className="absolute top-4 left-4 z-20">
        <a href="/" target="_blank" rel="noopener noreferrer">
        <img
          src={wedding?.logo || "/logo/logoblack.png"}
          alt="Eazie Wedding"
          className="h-16 w-auto object-contain opacity-80"
          />
        </a>
       
      </div>

      {/* Overlay */}
      <div className="absolute inset-0 bg-black/40 z-10 flex flex-col justify-center items-center text-center px-4">
        <h1 className="text-white text-4xl md:text-6xl font-playfair font-bold mb-4">
          {wedding?.banner_text || "Welcome to Our Wedding!"}
        </h1>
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
