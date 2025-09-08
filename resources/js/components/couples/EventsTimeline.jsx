import React, { useRef, useState } from "react";
import html2canvas from "html2canvas";
import { jsPDF } from "jspdf";

// Example background images for themes
import heartsBg from "../../Assets/hearts.png";
import floralBg from "../../Assets/floral.webp";
import elegantBg from "../../Assets/hearts2.webp";

const EventsTimeline = ({ events, coverPhoto }) => {
    const timelineRef = useRef();
    const [theme, setTheme] = useState("classic");

    // Export as Image
    const saveAsImage = async () => {
        const canvas = await html2canvas(timelineRef.current, { scale: 2 });
        const imgData = canvas.toDataURL("image/png");
        const link = document.createElement("a");
        link.href = imgData;
        link.download = "events-timeline.png";
        link.click();
    };

    // Export as PDF
    const saveAsPDF = async () => {
        const canvas = await html2canvas(timelineRef.current, { scale: 2 });
        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF("p", "mm", "a4");
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
        pdf.addImage(imgData, "PNG", 0, 0, pdfWidth, pdfHeight);
        pdf.save("events-timeline.pdf");
    };

    // Themes
    const themes = {
        classic: {
            container: "bg-gray-100 text-gray-900",
            style: {
                backgroundImage: `url(${coverPhoto})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
            },
        },
        floral: {
            container: "bg-pink-50 text-pink-900",
            style: {
                backgroundImage: `url(${floralBg})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
            },
        },
        elegant: {
            container: "bg-gray-900 text-white",
            style: {
                backgroundImage: `url(${elegantBg})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
            },
        },
        hearts: {
            container: "bg-white text-gray-800",
            style: {
                backgroundImage: `url(${heartsBg})`,
                backgroundSize: "150px 150px",
                backgroundRepeat: "repeat",
            },
        },
        romantic: {
            container: "bg-pink-100 text-pink-700",
            style: {
                backgroundImage: `url(${heartsBg})`,
                backgroundSize: "100px 100px",
                backgroundRepeat: "no-repeat",
            },
        },
    };

    return (
        <section className="relative py-16 px-6">
            {/* Theme Selector */}
            <div className="no-export flex justify-end mb-6">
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

            {/* Card */}
            <div
                ref={timelineRef}
                className={`relative max-w-xl mx-auto rounded-xl shadow-lg p-6 ${themes[theme].container}`}
                style={themes[theme].style}
            >
                {/* Header */}
                <div className="flex items-center justify-between mb-6">
                    <h2 className="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
                        <i className="fas fa-heart text-pink-500 mr-2 animate-pulse"></i>
                        Our Special Day
                    </h2>
                </div>

                {/* Decorative Divider */}
                <div className="text-center mb-8">
                    <span className="text-pink-300 text-xl">
                        💞 💐 💒 💍 💗
                    </span>
                </div>

                {/* Events Timeline */}
                <div className="space-y-6 border-l-2 border-pink-300 pl-4">
                    {events.map((event, index) => (
                        <div key={index} className="relative">
                            <div className="absolute -left-3 top-2 w-2.5 h-2.5 bg-pink-500 rounded-full shadow"></div>
                            <div>
                                <h3 className="text-lg font-semibold text-gray-800 font-playfair">
                                    {event.time} — {event.title}
                                </h3>
                                <p className="text-gray-600 italic text-sm">
                                    {event.desc}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Footer Decorations */}
                <div className="text-center mt-10">
                    <span className="text-pink-300 text-xl">💖 💌 💕</span>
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
        </section>
    );
};

export default EventsTimeline;
