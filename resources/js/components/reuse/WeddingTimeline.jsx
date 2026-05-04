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
   <section className="relative py-24 px-6 bg-gradient-to-b from-rose-50 via-white to-rose-50">

    <div className="max-w-5xl mx-auto">

        {/* Header */}
        <div className="text-center mb-16 relative">
            <h2 className="font-playfair text-4xl md:text-5xl text-gray-800">
                Our Special Day
            </h2>

            <div className="mt-4 mx-auto h-px w-24 bg-gradient-to-r from-transparent via-rose-400 to-transparent"></div>

            {isAdmin && (
                <button
                    type="button"
                    onClick={() => setShowModal(true)}
                    className="absolute right-0 top-0 bg-rose-500 text-white px-5 py-2 rounded-2xl shadow-md hover:bg-rose-600 transition text-sm"
                >
                    + Add Event
                </button>
            )}
        </div>

        {/* Timeline Container */}
        <div className="bg-white rounded-3xl shadow-xl p-10 md:p-14">

            {eventList.length > 0 ? (
                <div className="relative border-l-2 border-rose-200 pl-8 space-y-12">

                    {eventList.map((activity, index) => (
                        <div key={index} className="relative group">

                            {/* Timeline Dot */}
                            <div className="absolute -left-[18px] top-2 w-4 h-4 rounded-full bg-rose-400 border-4 border-white shadow"></div>

                            <div className="bg-rose-50/50 hover:bg-rose-100 transition rounded-2xl p-6 shadow-sm">

                                <div className="flex justify-between items-start gap-4">

                                    <div>
                                        <h3 className="text-lg font-semibold text-gray-800">
                                            {activity.time} — {activity.title}
                                        </h3>

                                        <p className="mt-2 text-gray-600 text-sm leading-relaxed">
                                            {activity.description}
                                        </p>
                                    </div>

                                    {isAdmin && (
                                        <button
                                            onClick={() => openDeleteModal(activity)}
                                            className="opacity-0 group-hover:opacity-100 transition text-red-500 hover:text-red-600"
                                            title="Delete event"
                                        >
                                            🗑
                                        </button>
                                    )}
                                </div>

                            </div>
                        </div>
                    ))}
                </div>
            ) : (
                <div className="text-center py-16">

                    <div className="w-16 h-16 mx-auto mb-6 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center">
                        💍
                    </div>

                    <p className="text-gray-500 mb-6">
                        No events added yet.
                    </p>

                    {isAdmin && (
                        <button
                            onClick={() => setShowModal(true)}
                            className="inline-flex items-center gap-2 bg-rose-500 text-white px-6 py-2.5 rounded-2xl shadow hover:bg-rose-600 transition"
                        >
                            <PlusCircleIcon className="h-5 w-5" />
                            Add First Event
                        </button>
                    )}
                </div>
            )}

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
