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
                      })
            )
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
        <div className="relative max-w-3xl mx-auto mb-12">
            {/* Theme Selector */}
            <div className="no-export flex justify-end mb-6">
                <div className="flex items-center gap-3 bg-white/80 border border-gray-200 rounded-lg px-3 py-2 shadow-sm">
                    <label className="font-medium text-gray-600 text-sm">
                        🎨 Theme:
                    </label>
                    <select
                        value={theme}
                        onChange={(e) => setTheme(e.target.value)}
                        className="border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition bg-white shadow-sm"
                    >
                        {Object.keys(themes).map((t) => (
                            <option key={t} value={t}>
                                {t.charAt(0).toUpperCase() + t.slice(1)}
                            </option>
                        ))}
                    </select>
                </div>
            </div>

            {/* Wedding Card */}
            <div
                ref={cardRef}
                className={`relative shadow-xl border rounded-xl p-10 text-center ${dynamicThemeConfig.container}`}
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
                {/* Background Image */}
                {themeConfig.bgImage && (
                    <img
                        src={themeConfig.bgImage}
                        alt=""
                        className="absolute inset-0 w-full h-full object-cover z-0"
                        style={{ opacity: themeConfig.bgOpacity }}
                    />
                )}

                {/* Card Content */}
                <div className="relative z-10">
                    <h2 className="text-2xl font-playfair font-bold mb-4">
                        <span
                            style={{
                                color: dynamicThemeConfig.primaryTextColor,
                            }}
                        >
                            You're Invited!
                        </span>
                    </h2>
                    <p className="text-lg mb-6 opacity-80">
                        <span
                            style={{
                                color: dynamicThemeConfig.secondaryTextColor,
                            }}
                        >
                            We joyfully invite you to celebrate the union of
                        </span>
                    </p>
                    <h1
                        className="text-4xl font-playfair font-semibold mb-2"
                        style={{ color: dynamicThemeConfig.secondaryTextColor }}
                    >
                        {wedding?.groom_name || "No Name"}{" "}
                        <span
                            style={{
                                color: dynamicThemeConfig.primaryTextColor,
                            }}
                        >
                            &
                        </span>{" "}
                        {wedding?.bride_name || "No Name"}
                    </h1>
                    {/* Families */}
                    <p className="text-gray-700 italic mb-2">
                        Son of {wedding?.groom_family || "_______"}
                    </p>
                    <p className="text-gray-700 italic mb-6">
                        Daughter of {wedding?.bride_family || "_______"}
                    </p>
                    {/* White Wedding */}
                    <p className="text-md italic mb-6 opacity-75">
                        {wedding?.wedding_date
                            ? new Date(wedding.wedding_date).toLocaleDateString(
                                  "en-US",
                                  {
                                      weekday: "long",
                                      year: "numeric",
                                      month: "long",
                                      day: "numeric",
                                  }
                              )
                            : "Date TBD"}
                    </p>
                    <p className="text-md mb-2">
                        Venue:{" "}
                        <span className="font-semibold">
                            {wedding?.white_venue || "Coming soon..."}
                        </span>
                    </p>
                    {/* Traditional Wedding (only show if provided) */}
                    {wedding?.trad_date && (
                        <div className="mt-6">
                            <p className="text-gray-600 text-md italic">
                                Traditional Wedding:
                            </p>
                            <p className="text-gray-500 text-md italic">
                                {new Date(wedding.trad_date).toLocaleDateString(
                                    "en-US",
                                    {
                                        weekday: "long",
                                        year: "numeric",
                                        month: "long",
                                        day: "numeric",
                                    }
                                )}
                            </p>
                            <p className="text-gray-700 text-md">
                                Venue:{" "}
                                <span className="font-semibold">
                                    {wedding?.trad_venue || "Coming soon..."}
                                </span>
                            </p>
                        </div>
                    )}
                    {/* Coordinates (optional, show if present) */}
                    {(wedding?.venue_lat || wedding?.venue_lng) && (
                        <p className="text-xs text-gray-500 mt-2">
                            White Wedding Location: {wedding.venue_lat},{" "}
                            {wedding.venue_lng}
                        </p>
                    )}
                    {(wedding?.trad_lat || wedding?.trad_lng) && (
                        <p className="text-xs text-gray-500 mt-2">
                            Traditional Wedding Location: {wedding.trad_lat},{" "}
                            {wedding.trad_lng}
                        </p>
                    )}
                    {/* Invitation Message and Slogan */}
                    {wedding?.invitation_message && (
                        <p className="text-md italic mt-4 opacity-80">
                            {wedding.invitation_message}
                        </p>
                    )}
                    {wedding?.slogan && (
                        <p className="text-md font-bold mt-2 text-pink-600">
                            <span
                                style={{
                                    color: dynamicThemeConfig.primaryTextColor,
                                }}
                            >
                                {wedding.slogan}
                            </span>
                        </p>
                    )}
                    {wedding.wedding_color && (
                        <div className="my-5">
                            <p className="font-semibold">Colours of the day</p>
                            <div className="flex items-center justify-center gap-2 mt-2">
                                <span
                                    style={{
                                        display: "inline-block",
                                        width: "32px",
                                        height: "32px",
                                        borderRadius: "50%",
                                        backgroundColor:
                                            wedding.wedding_color
                                                ?.primary_color,
                                        border: "2px solid #eee",
                                    }}
                                    title={wedding.wedding_color?.primary_color}
                                ></span>
                                <span
                                    style={{
                                        display: "inline-block",
                                        width: "32px",
                                        height: "32px",
                                        borderRadius: "50%",
                                        backgroundColor:
                                            wedding.wedding_color
                                                ?.secondary_color,
                                        border: "2px solid #eee",
                                    }}
                                    title={
                                        wedding.wedding_color?.secondary_color
                                    }
                                ></span>
                                <span
                                    style={{
                                        display: "inline-block",
                                        width: "32px",
                                        height: "32px",
                                        borderRadius: "50%",
                                        backgroundColor:
                                            wedding.wedding_color
                                                ?.tertiary_color,
                                        border: "2px solid #eee",
                                    }}
                                    title={
                                        wedding.wedding_color?.tertiary_color
                                    }
                                ></span>
                                <span
                                    style={{
                                        display: "inline-block",
                                        width: "32px",
                                        height: "32px",
                                        borderRadius: "50%",
                                        backgroundColor:
                                            wedding.wedding_color?.other_color,
                                        border: "2px solid #eee",
                                    }}
                                    title={wedding.wedding_color?.other_color}
                                ></span>
                            </div>
                        </div>
                    )}

                    {/* Cover Photo */}

                    <p className="text-sm mt-4 opacity-80">
                        Kindly save the date and join us in celebrating this
                        special day.
                    </p>
                </div>
            </div>

            {/* Export Buttons */}
            <div className="no-export flex justify-center gap-4 mt-6">
                <button
                    onClick={saveAsImage}
                    className="bg-pink-600 text-white px-4 py-2 rounded shadow hover:bg-pink-700"
                >
                    Save as Image
                </button>
                <button
                    onClick={saveAsPDF}
                    className="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700"
                >
                    Save as PDF
                </button>
            </div>
        </div>
    );
};

export default WeddingCard;
