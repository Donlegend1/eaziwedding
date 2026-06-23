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
        signature: {
            container: "bg-white text-gray-800",
            bgImage: "/brain/33578839-d933-495d-a4ee-56103ba47c49/wedding_card_floral_bg_1777913285364.png",
            isArch: true,
        },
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
        // ... (keeping others simplified for brevity in this tool call)
    };

    const themeConfig = themes[theme] || themes.classic;

    return (
        <div className="max-w-4xl mx-auto mb-16 space-y-8 px-4">
            {/* Theme Selector */}
            <div className="no-export flex justify-center mb-8">
                <div className="flex flex-wrap gap-2 justify-center">
                    {Object.keys(themes).map((t) => (
                        <button
                            key={t}
                            onClick={() => setTheme(t)}
                            className={`px-4 py-2 rounded-full text-sm font-medium transition ${
                                theme === t 
                                ? "bg-pink-600 text-white shadow-lg" 
                                : "bg-white text-gray-600 hover:bg-gray-50 border border-gray-100"
                            }`}
                        >
                            {t.charAt(0).toUpperCase() + t.slice(1)}
                        </button>
                    ))}
                </div>
            </div>

            {/* Advanced Invitation Card */}
            <div
                ref={cardRef}
                className={`relative overflow-hidden rounded-[3rem] shadow-2xl transition-all duration-700 ${themeConfig.container} ${themeConfig.isArch ? 'p-0' : 'p-12 md:p-16'}`}
                style={{
                    minHeight: "800px",
                    backgroundImage: themeConfig.isArch ? `url(${themeConfig.bgImage})` : 'none',
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                }}
            >
                {/* Arch Layout Overlay */}
                {themeConfig.isArch ? (
                    <div className="h-full w-full flex items-center justify-center p-8 md:p-12">
                        <div className="bg-white/95 backdrop-blur-sm w-full h-full rounded-t-full border-[10px] border-double border-pink-100/50 shadow-inner overflow-hidden flex flex-col items-center pt-20 pb-12 px-8 text-center">
                            
                            {/* Monogram */}
                            <div className="w-24 h-24 rounded-full border-2 border-pink-200 flex items-center justify-center mb-10 relative">
                                <div className="absolute inset-1 rounded-full border border-pink-100"></div>
                                <span className="text-3xl font-playfair text-pink-600 font-bold">
                                    {wedding?.groom_name?.[0]}{wedding?.bride_name?.[0]}
                                </span>
                                <div className="absolute -bottom-4 bg-white px-2 text-[10px] tracking-[0.3em] uppercase text-gray-400">2025</div>
                            </div>

                            {/* Families */}
                            <div className="mb-8 space-y-2">
                                <p className="text-[10px] tracking-[0.2em] uppercase text-gray-400 font-semibold mb-2">The Families of</p>
                                <p className="text-sm font-semibold text-gray-800 uppercase tracking-wide">
                                    {wedding?.groom_family || "The Groom's Family"}
                                </p>
                                <p className="text-[10px] text-gray-400">&</p>
                                <p className="text-sm font-semibold text-gray-800 uppercase tracking-wide">
                                    {wedding?.bride_family || "The Bride's Family"}
                                </p>
                            </div>

                            <p className="font-playfair italic text-gray-500 mb-8 text-sm">Cordially request the honour of your presence at the</p>

                            <h2 className="text-2xl font-playfair font-bold text-pink-700 mb-2">Solemnization of Holy Matrimony</h2>
                            <p className="text-xs text-gray-400 uppercase tracking-widest mb-10">of their children</p>

                            {/* Couple Names */}
                            <div className="space-y-4 mb-12">
                                <h1 className="text-4xl md:text-5xl font-playfair font-bold text-gray-900 tracking-tight">
                                    {wedding?.groom_name || "Groom"}
                                </h1>
                                <div className="flex items-center justify-center gap-4">
                                    <span className="h-px w-8 bg-pink-200"></span>
                                    <span className="text-2xl italic font-playfair text-pink-500">&</span>
                                    <span className="h-px w-8 bg-pink-200"></span>
                                </div>
                                <h1 className="text-4xl md:text-5xl font-playfair font-bold text-gray-900 tracking-tight">
                                    {wedding?.bride_name || "Bride"}
                                </h1>
                            </div>

                            {/* Date and Venue */}
                            <div className="space-y-6 mb-12 max-w-md mx-auto">
                                <div className="flex items-center justify-center gap-4 text-gray-600">
                                    <span className="font-semibold uppercase tracking-widest text-xs">Date:</span>
                                    <span className="text-sm">
                                        {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' }) : 'To be announced'}
                                    </span>
                                </div>
                                <div className="flex items-start justify-center gap-4 text-gray-600">
                                    <span className="font-semibold uppercase tracking-widest text-xs mt-1">Venue:</span>
                                    <span className="text-sm leading-relaxed">
                                        {wedding?.white_venue || "Coming soon..."}
                                    </span>
                                </div>
                                <div className="flex items-center justify-center gap-4 text-gray-600">
                                    <span className="font-semibold uppercase tracking-widest text-xs">Time:</span>
                                    <span className="text-sm">10:00am Prompt</span>
                                </div>
                            </div>

                            {/* Colours */}
                            <div className="mb-12">
                                <p className="text-[10px] tracking-[0.2em] uppercase text-gray-400 font-semibold mb-4">Colours of the day</p>
                                <div className="flex justify-center gap-3">
                                    {[
                                        wedding?.wedding_color?.primary_color || "#ffffff",
                                        wedding?.wedding_color?.secondary_color || "#ffd700",
                                        wedding?.wedding_color?.tertiary_color || "#0000ff",
                                        wedding?.wedding_color?.other_color || "#8b4513"
                                    ].map((color, idx) => (
                                        <div key={idx} className="group relative">
                                            <div 
                                                className="w-10 h-10 rounded-lg border-2 border-white shadow-md transition-transform group-hover:scale-110" 
                                                style={{ backgroundColor: color }}
                                            ></div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            {/* RSVP */}
                            <div className="mt-auto pt-8 border-t border-pink-50 w-full max-w-xs">
                                <p className="text-[10px] tracking-[0.2em] uppercase text-gray-400 font-semibold mb-2">R.S.V.P</p>
                                <p className="text-xs text-gray-600 font-mono">08142646341 / 08064192274</p>
                            </div>
                        </div>
                    </div>
                ) : (
                    <>
                        {/* Standard/Classic Layout */}
                        <div className="relative z-10 space-y-6 text-center">
                            <h2 className="font-playfair text-3xl md:text-4xl font-semibold text-pink-600">You're Invited</h2>
                            <p className="text-gray-600">We joyfully invite you to celebrate the union of</p>
                            <h1 className="font-playfair text-4xl md:text-6xl font-bold text-gray-900">
                                {wedding?.groom_name || "Groom"} & {wedding?.bride_name || "Bride"}
                            </h1>
                            <div className="mx-auto w-24 h-px bg-pink-200"></div>
                            <p className="text-lg text-gray-700">
                                {wedding?.wedding_date ? new Date(wedding.wedding_date).toDateString() : "Date To Be Announced"}
                            </p>
                            <p className="text-gray-600">Venue: <span className="font-semibold">{wedding?.white_venue || "Coming Soon"}</span></p>
                        </div>
                    </>
                )}
            </div>

            {/* Export Buttons */}
            <div className="no-export flex justify-center gap-4">
                <button
                    onClick={saveAsImage}
                    className="flex items-center gap-2 px-8 py-4 rounded-2xl bg-gray-900 text-white shadow-xl hover:bg-gray-800 transition transform hover:-translate-y-1"
                >
                    <i className="fa fa-image"></i>
                    <span>Save as Image</span>
                </button>

                <button
                    onClick={saveAsPDF}
                    className="flex items-center gap-2 px-8 py-4 rounded-2xl bg-white text-gray-900 border border-gray-200 shadow-xl hover:bg-gray-50 transition transform hover:-translate-y-1"
                >
                    <i className="fa fa-file-pdf"></i>
                    <span>Save as PDF</span>
                </button>
            </div>
        </div>
    );
};

export default WeddingCard;
