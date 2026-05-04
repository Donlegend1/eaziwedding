import React, { useRef, useState } from "react";
import html2canvas from "html2canvas";
import { jsPDF } from "jspdf";
import heartsImg from "../../Assets/hearts.png";
import heartsImg2 from "../../Assets/hearts2.webp";
import { div, p } from "framer-motion/client";

const WeddingCard = ({ wedding }) => {
    const cardRef = useRef();
    const [theme, setTheme] = useState("classic");

    // Wait for all images to load before export
    const waitForImages = async (container) => {
        const images = container.querySelectorAll("img");
        await Promise.all(
            Array.from(images).map((img) =>
                img.complete
                    ? Promise.resolve()
                    : new Promise((res) => {
                          img.onload = res;
                          img.onerror = res;
                      }),
            ),
        );
    };

    // Export as Image
    const saveAsImage = async () => {
        await waitForImages(cardRef.current);
        const canvas = await html2canvas(cardRef.current, {
            scale: 2,
            useCORS: true,
            allowTaint: false,
            ignoreElements: (el) => el.classList.contains("no-export"),
        });
        const imgData = canvas.toDataURL("image/png");
        const link = document.createElement("a");
        link.href = imgData;
        link.download = "wedding-card.png";
        link.click();
    };

    // Export as PDF
    const saveAsPDF = async () => {
        await waitForImages(cardRef.current);
        const canvas = await html2canvas(cardRef.current, {
            scale: 2,
            useCORS: true,
            allowTaint: false,
            ignoreElements: (el) => el.classList.contains("no-export"),
        });
        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF("p", "mm", "a4");
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
        pdf.addImage(imgData, "PNG", 0, 0, pdfWidth, pdfHeight);
        pdf.save("wedding-card.pdf");
    };

    // Theme configurations
    const themes = {
        // Existing themes
        classic: {
            container: "bg-white text-gray-800 border-gray-200",
        },
        floral: {
            container: "bg-pink-50 text-pink-800 border-pink-200 relative",
            bgImage: heartsImg2,
            bgOpacity: 0.2,
        },
        elegant: {
            container: "bg-gray-900 text-white border-gray-700",
        },
        romantic: {
            container: "bg-white text-gray-900 border-pink-400 relative",
            bgImage: heartsImg2,
            bgOpacity: 0.1,
        },
        golden: {
            container:
                "bg-gradient-to-r from-yellow-100 via-yellow-50 to-yellow-200 text-gray-900 border-yellow-400",
        },
        loveBorder: {
            container: "bg-white text-gray-800 border-gray-300 relative",
            borderImage: heartsImg2,
            borderWidth: 30,
        },
        heartsWatermark: {
            container: "bg-white text-gray-800 border-gray-200 relative",
            bgImage: heartsImg,
            bgOpacity: 0.2,
        },
        vintage: {
            container: "bg-beige-50 text-gray-700 border-gray-300 relative",
            bgImage: heartsImg2,
            bgOpacity: 0.15,
        },

        // NEW THEMES
        ocean: {
            container:
                "bg-gradient-to-b from-blue-300 via-blue-400 to-blue-500 text-white",
        },
        tropical: {
            container: "bg-yellow-50 text-green-800 border-green-300 relative",
            bgImage:
                "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80",
            bgOpacity: 0.15,
        },
        minimal: {
            container: "bg-gray-100 text-gray-900 border-gray-400",
            bgImage: null,
        },
        galaxy: {
            container: "bg-black text-white relative",
            bgImage:
                "https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=800&q=80",
            bgOpacity: 0.2,
        },
        retro: {
            container:
                "bg-orange-50 text-orange-900 border-orange-300 relative",
            bgImage:
                "https://images.unsplash.com/photo-1516802273409-68526ee1bdd6?auto=format&fit=crop&w=800&q=80",
            bgOpacity: 0.2,
        },
    };

    const themeConfig = themes[theme];

    // Dynamically inject wedding colors into theme config
    const weddingColors = wedding?.wedding_color || {};
    const dynamicThemeConfig = {
        ...themeConfig,
        primaryTextColor: weddingColors.primary_color || undefined,
        secondaryTextColor: weddingColors.secondary_color || undefined,
        accentBgColor: weddingColors.tertiary_color || undefined,
        borderColor: weddingColors.other_color || undefined,
    };
    return (
        <div className="max-w-4xl mx-auto mb-16 space-y-8">
            {/* ======================= */}
            {/* 🎨 Theme Selector */}
            {/* ======================= */}
            <div className="no-export flex justify-end">
                <div className="flex items-center gap-3 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl px-4 py-2 shadow-sm">
                    <span className="text-sm font-medium text-gray-600 dark:text-gray-300">
                        Theme
                    </span>

                    <select
                        value={theme}
                        onChange={(e) => setTheme(e.target.value)}
                        className="text-sm rounded-xl border-gray-300 dark:border-gray-700 focus:ring-2 focus:ring-rose-400 focus:border-rose-400 transition bg-transparent"
                    >
                        {Object.keys(themes).map((t) => (
                            <option key={t} value={t}>
                                {t.charAt(0).toUpperCase() + t.slice(1)}
                            </option>
                        ))}
                    </select>
                </div>
            </div>

            {/* ======================= */}
            {/* 💌 Invitation Card */}
            {/* ======================= */}
            <div
                ref={cardRef}
                className={`relative overflow-hidden rounded-3xl shadow-2xl text-center p-12 md:p-16 ${dynamicThemeConfig.container}`}
                style={{
                    ...(dynamicThemeConfig.borderImage
                        ? {
                              borderStyle: "solid",
                              borderWidth: `${dynamicThemeConfig.borderWidth}px`,
                              borderImage: `url(${dynamicThemeConfig.borderImage}) 30 stretch`,
                          }
                        : {}),
                    borderColor: dynamicThemeConfig.borderColor,
                }}
            >
                {/* Background */}
                {themeConfig.bgImage && (
                    <img
                        src={themeConfig.bgImage}
                        alt=""
                        className="absolute inset-0 w-full h-full object-cover"
                        style={{ opacity: themeConfig.bgOpacity }}
                    />
                )}

                {/* Soft Overlay */}
                <div className="absolute inset-0 bg-white/70 backdrop-blur-sm"></div>

                {/* Content */}
                <div className="relative z-10 space-y-6">
                    {/* Title */}
                    <h2 className="font-playfair text-3xl md:text-4xl font-semibold">
                        <span
                            style={{
                                color: dynamicThemeConfig.primaryTextColor,
                            }}
                        >
                            You're Invited
                        </span>
                    </h2>

                    <p className="text-gray-600 max-w-xl mx-auto">
                        We joyfully invite you to celebrate the union of
                    </p>

                    {/* Couple Names */}
                    <h1
                        className="font-playfair text-4xl md:text-5xl font-bold"
                        style={{ color: dynamicThemeConfig.secondaryTextColor }}
                    >
                        {wedding?.groom_name || "Groom"}{" "}
                        <span
                            style={{
                                color: dynamicThemeConfig.primaryTextColor,
                            }}
                        >
                            &
                        </span>{" "}
                        {wedding?.bride_name || "Bride"}
                    </h1>

                    {/* Divider */}
                    <div className="mx-auto w-24 h-px bg-gradient-to-r from-transparent via-rose-400 to-transparent"></div>

                    {/* Wedding Date */}
                    <p className="text-lg text-gray-700">
                        {wedding?.wedding_date
                            ? new Date(wedding.wedding_date).toLocaleDateString(
                                  "en-US",
                                  {
                                      weekday: "long",
                                      year: "numeric",
                                      month: "long",
                                      day: "numeric",
                                  },
                              )
                            : "Date To Be Announced"}
                    </p>

                    {/* Venue */}
                    <p className="text-gray-600">
                        Venue:{" "}
                        <span className="font-semibold">
                            {wedding?.white_venue || "Coming Soon"}
                        </span>
                    </p>

                    {/* Invitation Message */}
                    {wedding?.invitation_message && (
                        <p className="italic text-gray-700 max-w-lg mx-auto">
                            {wedding.invitation_message}
                        </p>
                    )}

                    {/* Slogan */}
                    {wedding?.slogan && (
                        <p
                            className="font-semibold text-lg"
                            style={{
                                color: dynamicThemeConfig.primaryTextColor,
                            }}
                        >
                            {wedding.slogan}
                        </p>
                    )}

                    {/* Wedding Colors */}
                    {wedding?.wedding_color && (
                        <div className="pt-6">
                            <p className="text-sm font-semibold mb-3 text-gray-600">
                                Colors Of The Day
                            </p>

                            <div className="flex justify-center gap-3">
                                {[
                                    wedding.wedding_color.primary_color,
                                    wedding.wedding_color.secondary_color,
                                    wedding.wedding_color.tertiary_color,
                                    wedding.wedding_color.other_color,
                                ].map((color, index) =>
                                    color ? (
                                        <span
                                            key={index}
                                            className="w-8 h-8 rounded-full border border-gray-200 shadow-sm"
                                            style={{ backgroundColor: color }}
                                            title={color}
                                        />
                                    ) : null,
                                )}
                            </div>
                        </div>
                    )}

                    {/* Footer Message */}
                    <p className="text-sm text-gray-500 pt-6">
                        Kindly save the date and join us in celebrating this
                        special moment.
                    </p>
                </div>
            </div>

            {/* ======================= */}
            {/* 📤 Export Buttons */}
            {/* ======================= */}
            <div className="no-export flex justify-center gap-4">
                <button
                    onClick={saveAsImage}
                    className="px-6 py-2.5 rounded-2xl bg-rose-500 text-white shadow-md hover:bg-rose-600 transition"
                >
                    Save as Image
                </button>

                <button
                    onClick={saveAsPDF}
                    className="px-6 py-2.5 rounded-2xl bg-emerald-500 text-white shadow-md hover:bg-emerald-600 transition"
                >
                    Save as PDF
                </button>
            </div>
        </div>
    );
};

export default WeddingCard;
