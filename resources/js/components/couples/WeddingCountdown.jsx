import React, { useState, useEffect } from "react";

const WeddingCountdown = ({ weddingDate }) => {
    const calculateTimeLeft = () => {
        const normalized = weddingDate.includes(" ")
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
            <p className="text-center text-gray-500 text-sm">
                Wedding date not set yet.
            </p>
        );
    }

    return (
        <div className="text-center bg-white p-6 rounded-2xl shadow-md max-w-md mx-auto my-5">
            <h2 className="text-2xl md:text-3xl font-semibold text-pink-700 mb-4 font-playfair">
                💍 Countdown to the Big Day
            </h2>
            {Object.keys(timeLeft).length > 0 ? (
                <div className="grid grid-cols-4 gap-4">
                    <div className="flex flex-col items-center">
                        <span className="text-3xl font-bold text-gray-800">
                            {timeLeft.days}
                        </span>
                        <span className="text-sm text-gray-500">Days</span>
                    </div>
                    <div className="flex flex-col items-center">
                        <span className="text-3xl font-bold text-gray-800">
                            {timeLeft.hours}
                        </span>
                        <span className="text-sm text-gray-500">Hours</span>
                    </div>
                    <div className="flex flex-col items-center">
                        <span className="text-3xl font-bold text-gray-800">
                            {timeLeft.minutes}
                        </span>
                        <span className="text-sm text-gray-500">Minutes</span>
                    </div>
                    <div className="flex flex-col items-center">
                        <span className="text-3xl font-bold text-gray-800">
                            {timeLeft.seconds}
                        </span>
                        <span className="text-sm text-gray-500">Seconds</span>
                    </div>
                </div>
            ) : (
                <p className="text-lg font-medium text-green-600">
                    🎉 Congratulations! The wedding day is here!
                </p>
            )}
        </div>
    );
};

export default WeddingCountdown;
