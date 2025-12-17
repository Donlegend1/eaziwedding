import React, { useState, useEffect } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";

const WeddingTimeline = ({ coverPhoto, activities = [] }) => {
    const defaultActivities = [
        {
            time: "10:00 AM",
            title: "Guests Arrival",
            desc: "Welcoming loved ones to the venue 💕",
        },
        {
            time: "10:30 AM",
            title: "Bridal Procession",
            desc: "The bride gracefully walks down the aisle 💒",
        },
        {
            time: "11:00 AM",
            title: "Exchange of Vows",
            desc: "Heartfelt promises and ring exchange 💍",
        },
        {
            time: "12:00 PM",
            title: "Reception",
            desc: "Music, dancing, and delicious food 🍽️",
        },
        {
            time: "3:00 PM",
            title: "Cake Cutting & Toasts",
            desc: "Sweet moments and loving words 🎂🥂",
        },
        {
            time: "4:00 PM",
            title: "First Dance",
            desc: "Our first dance as forever partners 💃🕺",
        },
        {
            time: "5:00 PM",
            title: "Party Time!",
            desc: "Let the celebration begin! 🎉",
        },
    ];

    const [showModal, setShowModal] = useState(false);
    const [eventForm, setEventForm] = useState({
        time: "",
        title: "",
        desc: "",
    });
    const [eventList, setEventList] = useState(
        activities.length > 0 ? activities : defaultActivities
    );
    const [pendingEvents, setPendingEvents] = useState([]);

    const handleEventInputChange = (e) => {
        const { name, value } = e.target;
        setEventForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleAddPendingEvent = (e) => {
        e.preventDefault();
        setPendingEvents((prev) => [...prev, eventForm]);
        setEventForm({ time: "", title: "", desc: "" });
    };

    const { setFlashMessage } = useFlashMessage
        ? useFlashMessage()
        : { setFlashMessage: () => {} };
    const handleSaveEvents = async () => {
        try {
            // Change '/api/events' to your actual endpoint
            const response = await axios.post("/api/events", {
                events: pendingEvents,
            });
            if (response.status === 200 || response.status === 201) {
                setEventList((prev) => [...prev, ...pendingEvents]);
                setPendingEvents([]);
                setShowModal(false);
                setFlashMessage &&
                    setFlashMessage({
                        type: "success",
                        message: "Events saved successfully!",
                    });
            } else {
                setFlashMessage &&
                    setFlashMessage({
                        type: "error",
                        message: "Failed to save events.",
                    });
            }
        } catch (error) {
            setFlashMessage &&
                setFlashMessage({
                    type: "error",
                    message: "Error saving events.",
                });
        }
    };

    return (
        <section
            className="relative py-16 px-6 bg-gray-100 text-gray-900"
            style={{
                backgroundImage: `url(${coverPhoto})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
            }}
        >
            {/* Overlay */}
            <div className="absolute inset-0 bg-white bg-opacity-80 backdrop-blur-sm rounded-xl"></div>

            <div className="relative max-w-xl mx-auto bg-white/70 backdrop-blur rounded-xl shadow-lg p-6">
                {/* Section Header */}
                <div className="flex items-center justify-between mb-6">
                    <h2 className="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
                        <i className="fas fa-heart text-pink-500 mr-2 animate-pulse"></i>
                        Our Special Day
                    </h2>

                    <button
                        type="button"
                        className="bg-pink-100 text-pink-700 px-3 py-1.5 text-sm rounded shadow hover:bg-pink-200 transition"
                        onClick={() => setShowModal(true)}
                    >
                        <i className="fas fa-edit mr-1"></i> Edit
                    </button>
                </div>

                {/* Decorative Divider */}
                <div className="text-center mb-8">
                    <span className="text-pink-300 text-xl">
                        💞 💐 💒 💍 💗
                    </span>
                </div>

                {/* Activities Timeline */}
                <div className="space-y-6 border-l-2 border-pink-300 pl-4">
                    {eventList.map((activity, index) => (
                        <div key={index} className="relative">
                            <div className="absolute -left-3 top-2 w-2.5 h-2.5 bg-pink-500 rounded-full shadow"></div>
                            <div>
                                <h3 className="text-lg font-semibold text-gray-800 font-playfair">
                                    {activity.time} — {activity.title}
                                </h3>
                                <p className="text-gray-600 italic text-sm">
                                    {activity.desc}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Footer Icons */}
                <div className="text-center mt-10">
                    {/* Edit Modal */}
                    {showModal && (
                        <div className="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
                            <div className="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative">
                                <button
                                    className="absolute top-2 right-2 text-gray-500 hover:text-gray-700"
                                    onClick={() => setShowModal(false)}
                                >
                                    &times;
                                </button>
                                <h3 className="text-lg font-bold mb-4">
                                    Add Event
                                </h3>
                                <form
                                    onSubmit={handleAddPendingEvent}
                                    className="space-y-3"
                                >
                                    <div>
                                        <label className="block text-sm font-medium mb-1">
                                            Time
                                        </label>
                                        <input
                                            type="time"
                                            name="time"
                                            value={eventForm.time}
                                            onChange={handleEventInputChange}
                                            className="w-full border rounded px-3 py-2"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium mb-1">
                                            Title
                                        </label>
                                        <input
                                            type="text"
                                            name="title"
                                            value={eventForm.title}
                                            onChange={handleEventInputChange}
                                            className="w-full border rounded px-3 py-2"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium mb-1">
                                            Description
                                        </label>
                                        <textarea
                                            name="desc"
                                            value={eventForm.desc}
                                            onChange={handleEventInputChange}
                                            className="w-full border rounded px-3 py-2"
                                        />
                                    </div>
                                    <button
                                        type="submit"
                                        className="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600 w-full"
                                    >
                                        Add More
                                    </button>
                                </form>
                                {pendingEvents.length > 0 && (
                                    <div className="mt-4">
                                        <h4 className="font-semibold mb-2">
                                            Pending Events
                                        </h4>
                                        <ul className="space-y-2">
                                            {pendingEvents.map((ev, idx) => (
                                                <li
                                                    key={idx}
                                                    className="bg-gray-50 border rounded p-2"
                                                >
                                                    <span className="font-bold">
                                                        {ev.time}
                                                    </span>{" "}
                                                    — {ev.title}
                                                    <div className="text-xs text-gray-600">
                                                        {ev.desc}
                                                    </div>
                                                </li>
                                            ))}
                                        </ul>
                                    </div>
                                )}
                                <button
                                    type="button"
                                    className="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-600 w-full mt-4"
                                    onClick={handleSaveEvents}
                                >
                                    Save Events
                                </button>
                            </div>
                        </div>
                    )}
                    <span className="text-pink-300 text-xl">💖 💌 💕</span>
                </div>
            </div>
        </section>
    );
};

export default WeddingTimeline;

if (document.getElementById("wedding-events")) {
    const Index = ReactDOM.createRoot(
        document.getElementById("wedding-events")
    );
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <WeddingTimeline />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
