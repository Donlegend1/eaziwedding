import React, { useState, useEffect } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";
import { Loader, PlusCircleIcon, Trash2Icon } from "lucide-react";

const WeddingTimeline = ({ coverPhoto }) => {
    const [showModal, setShowModal] = useState(false);
    const [eventForm, setEventForm] = useState({
        time: "",
        title: "",
        description: "",
    });
    const [eventList, setEventList] = useState([]);
    const [deleteModal, setDeleteModal] = useState(false);
    const [selectedActivity, setSelectedActivity] = useState({});
    const [loading, setLoading] = useState(null);
    const [pageLoading, setPageLoading] = useState(false);
    const { showMessage } = useFlashMessage();

    const handleEventInputChange = (e) => {
        const { name, value } = e.target;
        setEventForm((prev) => ({ ...prev, [name]: value }));
    };

    const firstSegment = (() => {
        const parts = window.location.pathname.split("/").filter(Boolean);
        return parts[0] || "";
    })();

    const handleGetEvents = async () => {
        try {
            setPageLoading(true);
            const response = await axios.get(
                `/api/wedding/events/${firstSegment}`
            );
            setEventList(response.data);
        } catch (error) {
            console.error("Error fetching Events:", error);
            showMessage("Error fetching Events", "error");
        } finally {
            setPageLoading(false);
        }
    };

    const handleSaveEvents = async () => {
        setLoading(true);
        try {
            const response = await axios.post(
                `/api/wedding/event/${firstSegment}`,

                eventForm
            );
            handleGetEvents();
            showMessage("Events saved successfully", "success");
            setShowModal(false);
        } catch (error) {
            showMessage("Error saving events", "error");
        } finally {
            setLoading(false);
        }
    };

    const isAdmin = Boolean(window.fromAdmin);

    const openDeleteModal = (activity) => {
        setSelectedActivity(activity);
        setDeleteModal(true);
    };

    const closeDeleteModal = () => {
        setSelectedActivity({});
        setDeleteModal(false);
    };
    const handleDeleteActivity = async () => {
        setLoading(true);
        try {
            const response = await axios.delete(
                `/api/event/${selectedActivity?.id}`
            );
            handleGetEvents();
            showMessage("Events Deleted successfully", "success");
            setDeleteModal(false);
        } catch (error) {
            showMessage("Error deleting events", "error");
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        handleGetEvents();
    }, []);

    return (
        <section
            className="relative py-16 px-6 text-gray-900"
            style={{
                backgroundImage: `url(${coverPhoto})`,
                backgroundSize: "cover",
                backgroundPosition: "center",
            }}
        >
            {/* Overlay */}
            <div className="absolute inset-0 bg-white/80 backdrop-blur-sm"></div>

            <div className="relative max-w-xl mx-auto bg-white/70 backdrop-blur rounded-2xl shadow-lg p-6 sm:p-8">
                {/* Header */}
                <div className="flex items-center justify-between mb-6">
                    <h2 className="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
                        <i className="fas fa-heart text-pink-500 mr-2 animate-pulse"></i>
                        Our Special Day
                    </h2>

                    {isAdmin && (
                        <button
                            type="button"
                            className="bg-pink-100 text-pink-700 px-3 py-1.5 text-sm rounded-lg shadow hover:bg-pink-200 transition"
                            onClick={() => setShowModal(true)}
                        >
                            <i className="fas fa-plus mr-1"></i> Add Event
                        </button>
                    )}
                </div>

                {/* Divider */}
                <div className="text-center mb-8">
                    <span className="text-pink-300 text-xl">
                        💞 💐 💒 💍 💗
                    </span>
                </div>

                {/* Timeline OR Empty State */}
                {eventList.length > 0 ? (
                    <div className="space-y-6 border-l-2 border-pink-300 pl-4">
                        {eventList.map((activity, index) => (
                            <div key={index} className="relative group">
                                <div className="absolute -left-3 top-2 w-2.5 h-2.5 bg-pink-500 rounded-full shadow"></div>

                                <div className="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 className="text-lg font-semibold text-gray-800 font-playfair">
                                            {activity.time} — {activity.title}
                                        </h3>
                                        <p className="text-gray-600 italic text-sm">
                                            {activity.description}
                                        </p>
                                    </div>

                                    {isAdmin && (
                                        <button
                                            onClick={() =>
                                                openDeleteModal(activity)
                                            }
                                            className="opacity-0 group-hover:opacity-100 transition text-red-600 hover:text-red-700"
                                            title="Delete event"
                                        >
                                            🗑
                                        </button>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="text-center py-12">
                        <p className="text-gray-500 italic mb-4">
                            No events added yet.
                        </p>
                        {isAdmin && (
                            <button
                                onClick={() => setShowModal(true)}
                                className="inline-flex items-center gap-2 rounded-lg bg-pink-500 px-4 py-2 text-white text-sm font-medium hover:bg-pink-600 transition"
                            >
                                <PlusCircleIcon className="h-5 w-5" />
                                Add First Event
                            </button>
                        )}
                    </div>
                )}

                {/* Footer Icons */}
                <div className="text-center mt-10">
                    <span className="text-pink-300 text-xl">💖 💌 💕</span>
                </div>
            </div>

            {/* MODALS OUTSIDE CONTENT FLOW */}
            <div className="text-center mt-10">
                {showModal && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-auto">
                        <div className="relative w-full max-w-md rounded-2xl bg-white shadow-xl p-6 sm:p-8 animate-fadeIn">
                            {/* Close button */}
                            <button
                                className="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition"
                                onClick={() => setShowModal(false)}
                            >
                                ✕
                            </button>

                            {/* Header */}
                            <div className="mb-6 text-center">
                                <h3 className="text-xl font-semibold text-gray-800">
                                    Add Event
                                </h3>
                                <p className="text-sm text-gray-500 mt-1">
                                    Add a moment to the wedding timeline
                                </p>
                            </div>

                            {/* Form */}
                            <form className="space-y-4">
                                {/* Time */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Time
                                    </label>
                                    <input
                                        type="time"
                                        name="time"
                                        value={eventForm.time}
                                        onChange={handleEventInputChange}
                                        className="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                                    />
                                </div>

                                {/* Title */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Title
                                    </label>
                                    <input
                                        type="text"
                                        name="title"
                                        placeholder="e.g. Wedding Ceremony"
                                        value={eventForm.title}
                                        onChange={handleEventInputChange}
                                        className="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                                    />
                                </div>

                                {/* Description */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Description
                                    </label>
                                    <textarea
                                        name="description"
                                        rows="3"
                                        placeholder="Short description of the event..."
                                        value={eventForm.description}
                                        onChange={handleEventInputChange}
                                        className="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-400 resize-none"
                                    />
                                </div>

                                {/* Action */}
                                <button
                                    type="button"
                                    disabled={loading}
                                    onClick={handleSaveEvents}
                                    className={`mt-6 flex items-center justify-center gap-2 w-full rounded-lg px-4 py-2.5 font-medium shadow transition
        ${
            loading
                ? "bg-pink-400 cursor-not-allowed"
                : "bg-pink-500 hover:bg-pink-600 active:scale-[0.98]"
        }
        text-white
    `}
                                >
                                    {loading ? (
                                        <>
                                            {/* Spinner */}
                                            <svg
                                                className="h-5 w-5 animate-spin"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                            >
                                                <circle
                                                    className="opacity-25"
                                                    cx="12"
                                                    cy="12"
                                                    r="10"
                                                    stroke="currentColor"
                                                    strokeWidth="4"
                                                />
                                                <path
                                                    className="opacity-75"
                                                    fill="currentColor"
                                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                                />
                                            </svg>

                                            <span>Saving...</span>
                                        </>
                                    ) : (
                                        <>
                                            <PlusCircleIcon className="h-5 w-5" />
                                            <span>Add Event</span>
                                        </>
                                    )}
                                </button>
                            </form>
                        </div>
                    </div>
                )}

                <span className="text-pink-300 text-xl">💖 💌 💕</span>
            </div>

            {deleteModal && (
                <div className="fixed inset-0 z-50 bg-black/50 flex items-center justify-center px-4">
                    <div className="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 relative animate-fadeIn">
                        {/* Header */}
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Remove Gallery Image
                            </h2>
                            <button
                                onClick={closeDeleteModal}
                                className="text-gray-400 hover:text-gray-600 text-2xl font-bold transition"
                            >
                                ×
                            </button>
                        </div>

                        {/* Icon + Message */}
                        <div className="flex flex-col items-center gap-4 py-4">
                            <p className="text-center text-gray-700">
                                Please confirm that you want to{" "}
                                <span className="font-semibold text-red-600">
                                    remove
                                </span>{" "}
                                this event.
                                <br />
                                This action cannot be undone.
                            </p>
                        </div>

                        {/* Actions */}
                        <div className="flex justify-end gap-3 mt-6">
                            <button
                                onClick={closeDeleteModal}
                                className="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={handleDeleteActivity}
                                className="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {loading ? <Loader /> : <Trash2Icon />}
                            </button>
                        </div>
                    </div>
                </div>
            )}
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
