import React, { useState, useEffect } from "react";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";
import ReactDOM from "react-dom/client";
import MapPicker from "./MapPicker";

const WeddingInvitation = () => {
    const [open, setOpen] = useState(false);
    const [weddingDetails, setWeddingDetails] = useState(null);
    const [formData, setFormData] = useState({});
    const [showTraditional, setShowTraditional] = useState(false);
    const { showMessage } = useFlashMessage();

    const firstSegment = window.location.pathname
        .split("/")
        .filter((segment) => segment !== "")[0];

    // Fetch wedding data
    const getWeddingData = async (slug) => {
        try {
            const response = await axios.get(`/api/wedding/${slug}`);
            setWeddingDetails(response.data);
        } catch (error) {
            console.error("Error fetching wedding data:", error);
        }
    };

    useEffect(() => {
        if (firstSegment) {
            getWeddingData(firstSegment);
        }
    }, []);

    // Keep formData in sync with weddingDetails
    useEffect(() => {
        if (weddingDetails) {
            setFormData({
                groom_name: weddingDetails.groom_name || "",
                bride_name: weddingDetails.bride_name || "",
                groom_family: weddingDetails.groom_family || "",
                bride_family: weddingDetails.bride_family || "",
                wedding_date: weddingDetails.wedding_date || "",
                white_venue: weddingDetails.white_venue || "",
                venue_lat: weddingDetails.venue_lat || "",
                venue_lng: weddingDetails.venue_lng || "",
                trad_venue: weddingDetails.trad_venue || "",
                trad_lat: weddingDetails.trad_lat || "",
                trad_lng: weddingDetails.trad_lng || "",
                trad_date: weddingDetails.trad_date || "",
            });
        }
    }, [weddingDetails]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData((prev) => ({ ...prev, [name]: value }));
    };

    // Save updated record
    const handleSave = async () => {
        try {
            await axios.post(`/api/weddings/${firstSegment}`, formData);

            showMessage("Wedding updated successfully!", "success");
            setOpen(false);
        } catch (err) {
            console.error(err);
            showMessage("Something went wrong.", "error");
        }
    };

    if (!weddingDetails) {
        return <p className="text-center py-10">Loading invitation...</p>;
    }

    return (
        <section className="relative max-w-3xl mx-auto bg-white shadow-xl border border-gray-200 rounded-xl p-10 text-center mb-12">
            {/* ✏️ Edit Button */}
            <div className="absolute top-4 right-4">
                <button
                    className="bg-gray-100 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-200 transition"
                    onClick={() => setOpen(true)}
                >
                    <i className="fas fa-edit mr-1"></i> Edit Invitation
                </button>
            </div>

            <h2 className="text-2xl font-playfair font-bold text-gray-800 mb-4">
                You're Invited!
            </h2>

            <p className="text-gray-600 text-lg mb-6">
                We joyfully invite you to celebrate the union of
            </p>

            <h1 className="text-4xl font-playfair font-semibold text-gray-900 mb-2">
                {formData.groom_name} <span className="text-pink-500">&</span>{" "}
                {formData.bride_name}
            </h1>

            {/* Families */}
            <p className="text-gray-700 italic mb-2">
                Son of {formData.groom_family || "_______"}
            </p>
            <p className="text-gray-700 italic mb-6">
                Daughter of {formData.bride_family || "_______"}
            </p>

            {/* White Wedding */}
            <p className="text-gray-500 text-md italic mb-6">
                {formData.wedding_date
                    ? new Date(formData.wedding_date).toLocaleDateString(
                          "en-US",
                          {
                              weekday: "long",
                              year: "numeric",
                              month: "long",
                              day: "numeric",
                          }
                      )
                    : "Date coming soon..."}
            </p>
            <p className="text-gray-700 text-md mb-2">
                Venue:{" "}
                <span className="font-semibold">
                    {formData.white_venue || "Coming soon..."}
                </span>
            </p>

            {/* Traditional Wedding (only show if provided) */}
            {formData.trad_date && (
                <div className="mt-6">
                    <p className="text-gray-600 text-md italic">
                        Traditional Wedding:
                    </p>
                    <p className="text-gray-500 text-md italic">
                        {new Date(formData.trad_date).toLocaleDateString(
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
                            {formData.trad_venue || "Coming soon..."}
                        </span>
                    </p>
                </div>
            )}

            <p className="text-gray-700 text-sm mt-4">
                Kindly save the date and join us in celebrating this special
                day.
            </p>

            {/* Modal */}
            {open && (
                <div className="fixed inset-0 flex items-center justify-center z-50">
                    {/* Overlay */}
                    <div
                        className="absolute inset-0 bg-black bg-opacity-50"
                        onClick={() => setOpen(false)}
                    ></div>

                    {/* Modal Box */}
                    <div className="bg-white rounded-lg shadow-lg w-full max-w-lg z-10 p-6">
                        <h2 className="text-xl font-bold mb-4">
                            Edit Wedding Invitation
                        </h2>

                        <div className="space-y-2">
                            <input
                                type="text"
                                name="groom_name"
                                value={formData.groom_name}
                                onChange={handleChange}
                                placeholder="Groom's Name"
                                className="w-full border rounded p-2"
                            />
                            <input
                                type="text"
                                name="bride_name"
                                value={formData.bride_name}
                                onChange={handleChange}
                                placeholder="Bride's Name"
                                className="w-full border rounded p-2"
                            />

                            {/* Family Names */}
                            <input
                                type="text"
                                name="groom_family"
                                value={formData.groom_family}
                                onChange={handleChange}
                                placeholder="e.g. Mr John Onoja of Otukpo Benue State"
                                className="w-full border rounded p-2"
                            />
                            <input
                                type="text"
                                name="bride_family"
                                value={formData.bride_family}
                                onChange={handleChange}
                                placeholder="e.g. Mr Godwin Okoh of Boki Cross River"
                                className="w-full border rounded p-2"
                            />

                            <input
                                type="date"
                                name="wedding_date"
                                value={formData.wedding_date}
                                onChange={handleChange}
                                className="w-full border rounded p-2"
                            />

                            {/* Venue Address Input Only */}
                            <input
                                type="text"
                                name="white_venue"
                                value={formData.white_venue || ""}
                                onChange={handleChange}
                                placeholder="Type venue address exactly as on Google Maps"
                                className="w-full border rounded p-2 mb-2"
                            />
                            {/* <MapPicker
                                value={formData.venue_lat && formData.venue_lng ? { lat: Number(formData.venue_lat), lng: Number(formData.venue_lng) } : undefined}
                                onSelect={(pos) =>
                                    setFormData((prev) => ({
                                        ...prev,
                                        venue_lat: pos.lat,
                                        venue_lng: pos.lng,
                                    }))
                                }
                            /> */}

                            {/* Toggle Traditional Wedding */}
                            <button
                                type="button"
                                className="px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200"
                                onClick={() =>
                                    setShowTraditional((prev) => !prev)
                                }
                            >
                                {showTraditional
                                    ? "Remove Traditional Wedding"
                                    : "Add Traditional Wedding"}
                            </button>

                            {showTraditional && (
                                <>
                                    <input
                                        type="date"
                                        name="trad_date"
                                        value={formData.trad_date}
                                        onChange={handleChange}
                                        className="w-full border rounded p-2"
                                    />
                                    {/* Traditional Venue Address Input Only */}
                                    <input
                                        type="text"
                                        name="trad_venue"
                                        value={formData.trad_venue || ""}
                                        onChange={handleChange}
                                        placeholder="Type traditional venue address exactly as on Google Maps"
                                        className="w-full border rounded p-2 mb-2"
                                    />
                                </>
                            )}
                        </div>

                        {/* Actions */}
                        <div className="flex justify-end mt-6 space-x-3">
                            <button
                                className="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
                                onClick={() => setOpen(false)}
                            >
                                Cancel
                            </button>
                            <button
                                className="px-4 py-2 bg-pink-500 text-white rounded hover:bg-pink-600"
                                onClick={handleSave}
                            >
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </section>
    );
};

export default WeddingInvitation;

if (document.getElementById("wedding-invitation")) {
    const Index = ReactDOM.createRoot(
        document.getElementById("wedding-invitation")
    );
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <WeddingInvitation />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
