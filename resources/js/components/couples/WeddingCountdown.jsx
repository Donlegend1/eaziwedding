import React, { useState, useEffect } from "react";

const WeddingCountdown = ({ weddingDate }) => {
    const calculateTimeLeft = () => {
        const normalized = weddingDate?.includes(" ")
            ? weddingDate.replace(" ", "T")
            : weddingDate;

        const targetDate = new Date(normalized);
        const now = new Date();
        const difference = targetDate - now;

        let timeLeft = {};

        if (difference > 0) {
            timeLeft = {
                days: Math.floor(difference / (1000 * 60 * 60 * 24)),
                hours: Math.floor((difference / (1000 * 60 * 60)) % 24),
                minutes: Math.floor((difference / 1000 / 60) % 60),
                seconds: Math.floor((difference / 1000) % 60),
            };
        }

        return timeLeft;
    };

    const [timeLeft, setTimeLeft] = useState(calculateTimeLeft());

    useEffect(() => {
        const timer = setInterval(() => {
            setTimeLeft(calculateTimeLeft());
        }, 1000);

        return () => clearInterval(timer);
    }, [weddingDate]);

    if (!weddingDate) {
        return (
            <div className="text-center py-16">
                <p className="text-gray-500 text-sm tracking-wide">
                    Wedding date not set yet.
                </p>
            </div>
        );
    }

    const TimeCard = ({ value, label }) => (
        <div className="relative group">
            <div className="absolute inset-0 bg-gradient-to-br from-pink-200 to-rose-100 rounded-2xl blur-md opacity-40 group-hover:opacity-60 transition"></div>
            <div className="relative bg-white/70 backdrop-blur-lg border border-white/40 shadow-xl rounded-2xl px-6 py-8 flex flex-col items-center">
                <span className="text-4xl md:text-5xl font-bold text-gray-800 tracking-tight">
                    {String(value).padStart(2, "0")}
                </span>
                <span className="text-xs uppercase tracking-widest text-gray-500 mt-2">
                    {label}
                </span>
            </div>
        </div>
    );

    return (
        <section className="relative py-20 px-6 bg-gradient-to-b from-rose-50 via-white to-rose-50">
            <div className="max-w-5xl mx-auto text-center">

                {/* Heading */}
                <div className="mb-12">
                    <h2 className="font-playfair text-3xl md:text-5xl font-semibold text-gray-800">
                        Countdown to the Big Day
                    </h2>
                    <div className="mt-4 mx-auto h-px w-24 bg-gradient-to-r from-transparent via-rose-400 to-transparent"></div>
                </div>

                {Object.keys(timeLeft).length > 0 ? (
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <TimeCard value={timeLeft.days} label="Days" />
                        <TimeCard value={timeLeft.hours} label="Hours" />
                        <TimeCard value={timeLeft.minutes} label="Minutes" />
                        <TimeCard value={timeLeft.seconds} label="Seconds" />
                    </div>
                ) : (
                    <div className="mt-8 bg-white shadow-xl rounded-3xl p-10 border border-rose-100">
                        <h3 className="text-2xl md:text-3xl font-semibold text-rose-600">
                            🎉 It’s Wedding Day!
                        </h3>
                        <p className="mt-4 text-gray-600">
                            Today marks the beginning of a beautiful forever.
                        </p>
                    </div>
                )}
            </div>
        </section>
    );
};

export default WeddingCountdown;