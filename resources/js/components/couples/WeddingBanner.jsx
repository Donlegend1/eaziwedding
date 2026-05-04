import React from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";

const WeddingBanner = ({ wedding }) => {
    const formattedDate = wedding?.wedding_date
        ? new Date(wedding.wedding_date).toLocaleDateString("en-US", {
              month: "long",
              day: "numeric",
              year: "numeric",
          })
        : null;

    return (
        <section className="relative w-full h-[95vh] md:h-screen overflow-hidden">

            {/* Background */}
            <img
                src={wedding?.cover_photo || "/images/default-banner.webp"}
                alt="Wedding Banner"
                className="absolute inset-0 w-full h-full object-cover scale-105"
            />

            {/* Elegant Overlay */}
            <div className="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/80" />

            {/* Subtle vignette */}
            <div className="absolute inset-0 bg-black/10 backdrop-blur-[2px]" />

            {/* Logo */}
            <div className="absolute top-6 left-6 z-20">
                <a href="/" target="_blank" rel="noopener noreferrer">
                    <div className="bg-white/50 backdrop-blur-md px-2 py-1 rounded-full shadow-md">
                        <img
                            src={wedding?.logo || "/logo/logoblack.png"}
                            alt="Wedding Logo"
                            className="h-10 md:h-12 w-auto object-contain"
                        />
                    </div>
                </a>
            </div>

            {/* Main Content */}
            <div className="relative z-10 h-full flex items-center justify-center px-6">
                <div className="max-w-4xl text-center text-white">

                    {/* Couple Names */}
                    {(wedding?.groom_name && wedding?.bride_name) && (
                        <h2 className="font-playfair text-3xl md:text-5xl font-semibold tracking-wide mb-4 opacity-90">
                            {wedding.groom_name} <span className="mx-2">&</span> {wedding.bride_name}
                        </h2>
                    )}

                    {/* Invitation Message */}
                    <h1 className="font-playfair text-4xl md:text-6xl font-bold leading-tight drop-shadow-xl">
                        {wedding?.invitation_message || "We Are Getting Married"}
                    </h1>

                    {/* Subtitle */}
                    {wedding?.banner_subtitle && (
                        <p className="mt-5 text-white/90 text-lg md:text-xl max-w-2xl mx-auto">
                            {wedding.banner_subtitle}
                        </p>
                    )}

                    {/* Decorative Divider */}
                    <div className="mt-8 flex items-center justify-center gap-3">
                        <span className="h-px w-12 bg-white/60"></span>
                        <span className="text-white/80 text-sm tracking-widest uppercase">
                            Save the Date
                        </span>
                        <span className="h-px w-12 bg-white/60"></span>
                    </div>

                    {/* Wedding Date */}
                    {formattedDate && (
                        <p className="mt-4 text-xl md:text-2xl font-light tracking-wide">
                            {formattedDate}
                        </p>
                    )}

                </div>
            </div>

            {/* Scroll Indicator */}
            <div className="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center text-white/70">
                <span className="text-xs tracking-widest uppercase mb-2">
                    Scroll
                </span>
                <div className="w-[2px] h-10 bg-white/50 animate-pulse"></div>
            </div>
        </section>
    );
};

export default WeddingBanner;

if (document.getElementById("wedding-banner")) {
    const Index = ReactDOM.createRoot(
        document.getElementById("wedding-banner")
    );
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <WeddingBanner />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}