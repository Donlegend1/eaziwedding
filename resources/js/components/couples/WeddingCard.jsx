import React, { useEffect, useRef, useState } from "react";
import ReactDOM from "react-dom/client";
import axios from "axios";
import html2canvas from "html2canvas";
import { jsPDF } from "jspdf";
import {
    FlashMessageProvider,
    useFlashMessage,
} from "../Alert/FlashMessageContext";

const WeddingCard = ({ wedding, studio = false }) => {
    const cardRef = useRef();
    const savedTheme = wedding?.wedding_card?.theme || wedding?.weddingCard?.theme;
    const [theme, setTheme] = useState(savedTheme || "signature");
    const [saving, setSaving] = useState(false);
    const [shareNote, setShareNote] = useState("");
    const { showMessage } = useFlashMessage();

    useEffect(() => {
        if (savedTheme) {
            setTheme(savedTheme);
        }
    }, [savedTheme]);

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

    const saveTheme = async () => {
        if (!wedding?.slug) return;
        setSaving(true);
        try {
            await axios.post(`/api/weddings/${wedding.slug}/card`, {
                theme,
                invitation_text: wedding.invitation_message || "",
            });
            showMessage("Wedding card saved.", "success");
        } catch (error) {
            showMessage(error.response?.data?.message || "Could not save this card.", "error");
        } finally {
            setSaving(false);
        }
    };

    const copyShareLink = async () => {
        const url = window.publicWeddingUrl || `${window.location.origin}/${wedding?.slug || ""}`;
        try {
            await navigator.clipboard.writeText(url);
            setShareNote("Link copied");
            showMessage("Share link copied.", "success");
        } catch (error) {
            setShareNote(url);
        }
    };

    // Theme configurations
    const themes = {
        signature: {
            container: "bg-white text-gray-800",
            bgImage: "/images/wedding_card_floral_bg.png",
            isArch: true,
        },
        geometric: {
            container: "bg-[#faf7f2] text-[#4a3b32]",
            bgImage: "/images/golden_hexagon_floral_bg.png",
            isHexagon: true,
        },
        magnolia: {
            container: "bg-black text-white",
            bgImage: "/images/black_pink_floral_bg.png",
            isMagnolia: true,
        },
        lily: {
            container: "bg-[#faf9f6] text-[#4a3b32]",
            bgImage: "/images/cream_lily_swirl_bg.png",
            isLily: true,
        },
        lavender: {
            container: "bg-[#fcfbf9] text-[#332244]",
            bgImage: "/images/purple_rose_floral_bg.png",
            isLavender: true,
        },
        vintage: {
            container: "bg-[#fcfbf9] text-[#4a3b32]",
            bgImage: "/images/vintage_flower_swirl_bg.png",
            isVintage: true,
        },
    };

    const activeThemes = wedding?.plan === 'basic'
        ? {
            signature: themes.signature,
            geometric: themes.geometric,
            magnolia: themes.magnolia,
          }
        : themes;

    const themeConfig = activeThemes[theme] || activeThemes.signature;

    return (
        <div className="max-w-4xl mx-auto mb-16 space-y-8 px-4">
            {/* Theme Selector */}
            <div className="no-export flex justify-center mb-8">
                <div className="flex flex-wrap gap-2 justify-center">
                    {Object.keys(activeThemes).map((t) => (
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
                className={`relative overflow-hidden rounded-[3rem] shadow-2xl transition-all duration-700 ${themeConfig.container} ${(themeConfig.isArch || themeConfig.isHexagon || themeConfig.isMagnolia || themeConfig.isLily || themeConfig.isLavender || themeConfig.isVintage) ? 'p-0' : 'p-12 md:p-16'}`}
                style={{
                    minHeight: "800px",
                    backgroundImage: (themeConfig.isArch || themeConfig.isHexagon || themeConfig.isMagnolia || themeConfig.isLily || themeConfig.isLavender || themeConfig.isVintage) ? `url(${themeConfig.bgImage})` : 'none',
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                }}
            >
                {/* Theme Layouts */}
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
                ) : themeConfig.isHexagon ? (
                    <div className="h-full w-full flex items-center justify-center p-8 md:p-12 min-h-[800px]">
                        <div className="w-full h-full flex flex-col items-center justify-center text-center px-6 md:px-16 py-20">
                            
                            {/* Text: Join us for the wedding of */}
                            <p className="text-xs uppercase tracking-[0.25em] text-[#8a7565] font-semibold mb-8">
                                Join us for the wedding of
                            </p>

                            {/* Couple Names */}
                            <div className="space-y-4 mb-10">
                                <h1 className="text-5xl md:text-6xl font-playfair text-[#4a3b32] tracking-wide font-normal italic">
                                    {wedding?.groom_name || "Sacha"}
                                </h1>
                                <div className="text-3xl font-playfair text-[#c5a880] italic font-light">&</div>
                                <h1 className="text-5xl md:text-6xl font-playfair text-[#4a3b32] tracking-wide font-normal italic">
                                    {wedding?.bride_name || "Phyllis"}
                                </h1>
                            </div>

                            {/* Date Section with lines */}
                            <div className="flex items-center justify-center gap-4 text-[#4a3b32] my-8 max-w-sm mx-auto">
                                <div className="flex flex-col items-center">
                                    <div className="w-16 border-t border-[#8a7565]/40"></div>
                                    <span className="uppercase text-[11px] tracking-[0.2em] font-semibold py-1.5 font-playfair text-[#8a7565]">
                                        {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleDateString('en-US', { month: 'short' }) : 'NOVEMBER'}
                                    </span>
                                    <div className="w-16 border-b border-[#8a7565]/40"></div>
                                </div>
                                <span className="text-4xl font-bold font-playfair px-2 text-[#4a3b32] -mt-1">
                                    {wedding?.wedding_date ? new Date(wedding.wedding_date).getDate() : '14'}
                                </span>
                                <div className="flex flex-col items-center">
                                    <div className="w-16 border-t border-[#8a7565]/40"></div>
                                    <span className="uppercase text-[11px] tracking-[0.2em] font-semibold py-1.5 font-playfair text-[#8a7565]">
                                        {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }) : '6:00 PM'}
                                    </span>
                                    <div className="w-16 border-b border-[#8a7565]/40"></div>
                                </div>
                            </div>

                            {/* Venue */}
                            <div className="max-w-md mx-auto mb-10">
                                <p className="text-xs uppercase tracking-[0.15em] text-[#6e5d53] leading-relaxed font-semibold">
                                    {wedding?.white_venue || "123 ANYWHERE ST., ANY CITY, ST 12345"}
                                </p>
                            </div>

                            {/* RSVP */}
                            <div className="mt-4 pt-6 border-t border-[#8a7565]/20 w-full max-w-xs text-center">
                                <p className="text-[10px] tracking-[0.2em] uppercase text-[#8a7565] font-semibold mb-2">RSVP TO</p>
                                <p className="text-xs text-[#4a3b32] font-semibold tracking-wider font-mono">
                                    {wedding?.rsvp_phone || "08142646341 / 08064192274"}
                                </p>
                            </div>
                        </div>
                    </div>
                ) : themeConfig.isMagnolia ? (
                    <div className="h-full w-full flex min-h-[800px] text-white">
                        {/* Left Spacer for Background Art */}
                        <div className="w-[38%] md:w-[42%] shrink-0"></div>

                        {/* Right Content Area */}
                        <div className="w-[62%] md:w-[58%] flex flex-col items-center justify-center text-center pr-6 pl-2 md:pr-12 md:pl-4 py-16">
                            
                            {/* Families Header */}
                            <p className="text-[10px] md:text-xs uppercase tracking-[0.2em] text-gray-300 font-semibold mb-6">
                                Together with their families
                            </p>

                            {/* Groom Section */}
                            <div className="space-y-1 mb-4">
                                <h1 className="text-3xl md:text-4xl font-playfair font-bold tracking-wider text-white uppercase">
                                    {wedding?.groom_name || "JOSEPH"}
                                </h1>
                                <p className="text-lg md:text-xl font-playfair italic text-[#ffadd2] tracking-wide">
                                    {wedding?.groom_family ? `The family of ${wedding.groom_family}` : "Stephen Peterson"}
                                </p>
                            </div>

                            {/* Separator */}
                            <div className="flex items-center justify-center gap-2 my-4 w-full">
                                <span className="text-xs text-[#ffadd2]/50">•••••••••••••••••</span>
                                <span className="text-sm font-semibold tracking-widest text-[#ffadd2]">AND</span>
                                <span className="text-xs text-[#ffadd2]/50">•••••••••••••••••</span>
                            </div>

                            {/* Bride Section */}
                            <div className="space-y-1 mb-6">
                                <h1 className="text-3xl md:text-4xl font-playfair font-bold tracking-wider text-white uppercase">
                                    {wedding?.bride_name || "PAULA"}
                                </h1>
                                <p className="text-lg md:text-xl font-playfair italic text-[#ffadd2] tracking-wide">
                                    {wedding?.bride_family ? `The family of ${wedding.bride_family}` : "Rose Jean"}
                                </p>
                            </div>

                            {/* Invite text */}
                            <p className="text-[10px] md:text-xs uppercase tracking-[0.15em] text-gray-300 font-medium max-w-xs mx-auto mb-8 leading-relaxed">
                                Invite you to join them at their wedding
                            </p>

                            {/* Date and Time */}
                            <div className="space-y-1 mb-8">
                                <p className="text-lg md:text-xl font-playfair italic text-white">
                                    {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : "August 10, 2020"}
                                </p>
                                <p className="text-md md:text-lg font-playfair italic text-[#ffadd2]/90">
                                    {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }) : "at 1:00 pm"}
                                </p>
                            </div>

                            {/* Venue Location */}
                            <div className="space-y-1 mb-8 max-w-xs mx-auto text-gray-200">
                                <p className="text-md md:text-lg font-playfair italic">
                                    {wedding?.white_venue || "Crystal Gardens"}
                                </p>
                                {!wedding?.white_venue && (
                                    <>
                                        <p className="text-xs tracking-wider font-light text-gray-400">123 E Avenue</p>
                                        <p className="text-xs tracking-wider font-light text-gray-400">Nashville, TN 37027</p>
                                    </>
                                )}
                            </div>

                            {/* Footer */}
                            <p className="text-sm font-playfair italic text-[#ffadd2] mt-2">
                                reception to follow
                            </p>
                        </div>
                    </div>
                ) : themeConfig.isLily ? (
                    <div className="h-full w-full flex items-center justify-center p-8 md:p-16 min-h-[800px] text-[#4a3b32]">
                        <div className="w-full h-full flex flex-col items-center justify-center text-center px-6 md:px-12 py-16">
                            
                            {/* Invitation Message */}
                            <p className="text-sm tracking-wide text-[#5c4c3c] max-w-sm mb-10 leading-relaxed">
                                We warmly invite you to join the wedding ceremony of
                            </p>

                            {/* Couple Names */}
                            <div className="space-y-2 mb-12">
                                <h1 className="text-4xl md:text-5xl font-playfair font-normal tracking-wide text-[#3a2d24]">
                                    {wedding?.groom_name || "Natasha"}
                                </h1>
                                <span className="text-3xl font-playfair text-[#8a7565] italic font-light">&</span>
                                <h1 className="text-4xl md:text-5xl font-playfair font-normal tracking-wide text-[#3a2d24]">
                                    {wedding?.bride_name || "Gragory"}
                                </h1>
                            </div>

                            {/* Date Section */}
                            <div className="space-y-2 mb-12 text-[#4a3b32]">
                                <p className="text-md md:text-lg font-semibold tracking-wide">
                                    {wedding?.wedding_date ? `On ${new Date(wedding.wedding_date).toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}` : "On Monday 7th April 2014"}
                                </p>
                                <p className="text-sm tracking-wider text-[#7a685a]">
                                    {wedding?.wedding_date ? `at ${new Date(wedding.wedding_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}` : "at 05:00 p.m."}
                                </p>
                            </div>

                            {/* Venue Section */}
                            <div className="space-y-1.5 text-center text-[#4a3b32]">
                                <span className="block text-xs uppercase tracking-[0.2em] text-[#8a7565] font-bold">Venue</span>
                                <p className="text-sm font-semibold tracking-wide max-w-xs mx-auto">
                                    {wedding?.white_venue || "Little Flower Chinese Restaurant, New York, USA"}
                                </p>
                            </div>
                        </div>
                    </div>
                ) : themeConfig.isLavender ? (
                    <div className="h-full w-full flex items-center justify-center p-8 md:p-16 min-h-[800px] text-[#332244]">
                        <div className="w-full h-full flex flex-col items-center justify-center text-center px-6 md:px-12 pt-40 pb-16">
                            
                            {/* Header */}
                            <p className="text-[10px] md:text-xs uppercase tracking-[0.2em] text-[#5c4c6c] font-semibold mb-6">
                                Together with their families
                            </p>

                            {/* Couple Names */}
                            <div className="space-y-2 mb-8">
                                <h1 className="text-4xl md:text-5xl font-playfair font-normal italic tracking-wide text-[#231233]">
                                    {wedding?.groom_name || "Stacey Rogers"}
                                </h1>
                                <span className="text-2xl font-playfair text-[#8a65a5] italic font-light">&amp;</span>
                                <h1 className="text-4xl md:text-5xl font-playfair font-normal italic tracking-wide text-[#231233]">
                                    {wedding?.bride_name || "Michael Jones"}
                                </h1>
                            </div>

                            {/* Request Honor */}
                            <p className="text-[10px] md:text-xs uppercase tracking-[0.15em] text-[#5c4c6c] font-medium max-w-xs mx-auto mb-8 leading-relaxed">
                                Request the honor of your presence at their wedding
                            </p>

                            {/* Date Section */}
                            <div className="space-y-2 mb-8 text-[#332244]">
                                <p className="text-xs uppercase tracking-[0.15em] font-semibold text-[#231233] leading-relaxed">
                                    {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).toUpperCase() : "SATURDAY, THE FIRST OF MAY, TWO-THOUSAND TWENTY-ONE"}
                                </p>
                                <p className="text-lg font-playfair italic text-[#8a65a5]">
                                    {wedding?.wedding_date ? `at ${new Date(wedding.wedding_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }).toLowerCase()}` : "at three o'clock in the afternoon"}
                                </p>
                            </div>

                            {/* Venue Section */}
                            <div className="space-y-1 text-center text-[#332244] mb-10 max-w-xs mx-auto">
                                <p className="text-xs uppercase tracking-[0.15em] font-semibold">
                                    {wedding?.white_venue || "The Ridge, 122 South Street, Nashville, TN 32122"}
                                </p>
                            </div>

                            {/* Footer */}
                            <p className="text-md font-playfair italic text-[#8a65a5]">
                                reception to follow
                            </p>
                        </div>
                    </div>
                ) : themeConfig.isVintage ? (
                    <div className="h-full w-full flex flex-col justify-between p-8 md:p-12 min-h-[800px] text-[#4a3b32]">
                        {/* Top Section: Slogan on the Left */}
                        <div className="w-[55%] text-left pt-6 pl-4">
                            <p className="text-xs md:text-sm font-playfair italic leading-relaxed text-[#7c6655] max-w-[280px]">
                                {wedding?.slogan || "A friendship that was shared by two has grown into a love so true, In celebration of that love"}
                            </p>
                        </div>

                        {/* Middle Section: Couple Names */}
                        <div className="my-10 text-center select-none">
                            <h1 className="text-4xl md:text-5xl font-playfair font-normal text-[#5c4738] tracking-wide italic">
                                {wedding?.groom_name || "Janet Daniels"}
                            </h1>
                            <p className="text-xl font-playfair italic text-[#8a7260] my-2">and</p>
                            <h1 className="text-4xl md:text-5xl font-playfair font-normal text-[#5c4738] tracking-wide italic">
                                {wedding?.bride_name || "Benjamin Fox"}
                            </h1>
                        </div>

                        {/* Bottom Section: Details on the Right */}
                        <div className="w-[60%] ml-auto text-right pr-4 pb-6 space-y-4">
                            <p className="text-[10px] md:text-xs uppercase tracking-[0.15em] text-[#7c6655] font-semibold leading-relaxed">
                                exchange marriage vows<br />
                                and begin our new life together
                            </p>

                            <div className="space-y-1 text-[#4a3b32]">
                                <p className="text-xs md:text-sm uppercase tracking-[0.1em] font-semibold text-[#8a7260]">
                                    {wedding?.wedding_date ? `on ${new Date(wedding.wedding_date).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })}` : "on Saturday the twentieth of July"}
                                </p>
                                <p className="text-xs md:text-sm tracking-wide">
                                    {wedding?.wedding_date ? new Date(wedding.wedding_date).toLocaleDateString('en-US', { year: 'numeric' }) : "Two thousand sixteen"}
                                </p>
                                <p className="text-xs md:text-sm tracking-wide">
                                    {wedding?.wedding_date ? `at ${new Date(wedding.wedding_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}` : "at seven o'clock in the evening"}
                                </p>
                            </div>

                            <div className="text-xs md:text-sm tracking-wide text-[#4a3b32] leading-relaxed">
                                <p className="font-semibold">{wedding?.white_venue || "Always & Forever Weddings and Receptions"}</p>
                                {!wedding?.white_venue && (
                                    <>
                                        <p>2902 Lake E Drive</p>
                                        <p>Las Vegas, NV 89117</p>
                                    </>
                                )}
                            </div>

                            <p className="text-sm font-playfair italic text-[#8a7260] pt-2">
                                Reception to follow
                            </p>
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
            <div className="no-export flex flex-wrap justify-center gap-4">
                {studio && (
                    <>
                        <button
                            onClick={saveTheme}
                            disabled={saving}
                            className="flex items-center gap-2 px-8 py-4 rounded-2xl bg-indigo-600 text-white shadow-xl hover:bg-indigo-700 transition disabled:opacity-70"
                        >
                            {saving ? "Saving..." : "Save theme"}
                        </button>
                        <button
                            onClick={copyShareLink}
                            className="flex items-center gap-2 px-8 py-4 rounded-2xl bg-emerald-600 text-white shadow-xl hover:bg-emerald-700 transition"
                        >
                            Copy share link
                        </button>
                    </>
                )}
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
            {shareNote && <p className="no-export text-center text-sm text-gray-500">{shareNote}</p>}
        </div>
    );
};

const StudioRoot = () => {
    const [wedding, setWedding] = useState(null);
    const slug = window.weddingSlug || window.location.pathname.split("/").filter(Boolean)[0];

    useEffect(() => {
        if (!slug) return;
        axios.get(`/api/wedding/${slug}`).then((response) => setWedding(response.data));
    }, [slug]);

    if (!wedding) {
        return <p className="text-center text-gray-500 py-10">Loading card studio...</p>;
    }

    return <WeddingCard wedding={wedding} studio />;
};

export default WeddingCard;

if (document.getElementById("wedding-card-studio")) {
    ReactDOM.createRoot(document.getElementById("wedding-card-studio")).render(
        <React.StrictMode>
            <FlashMessageProvider>
                <StudioRoot />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
