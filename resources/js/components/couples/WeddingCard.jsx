import React, { useRef, useState } from "react";
import html2canvas from "html2canvas";
import { jsPDF } from "jspdf";
import heartsImg from "../../Assets/hearts.png";
import heartsImg2 from "../../Assets/hearts2.webp";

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
                className={`relative shadow-xl border rounded-xl p-10 text-center ${themeConfig.container}`}
                style={
                    themeConfig.borderImage
                        ? {
                              borderStyle: "solid",
                              borderWidth: `${themeConfig.borderWidth}px`,
                              borderImage: `url(${themeConfig.borderImage}) 30 stretch`,
                          }
                        : {}
                }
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
                        You're Invited!
                    </h2>
                    <p className="text-lg mb-6 opacity-80">
                        We joyfully invite you to celebrate the union of
                    </p>
                    <h1 className="text-4xl font-playfair font-semibold mb-2">
                        {wedding?.groom_name || "No Name"}{" "}
                        <span className="text-pink-500">&</span>{" "}
                        {wedding?.bride_name || "No Name"}
                    </h1>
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
                            {wedding?.venue || "Coming soon..."}
                        </span>
                    </p>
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
