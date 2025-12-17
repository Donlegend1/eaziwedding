import React, { useState, useEffect } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";

export default function BannerEditor() {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [selectedImage, setSelectedImage] = useState(null);
    const [previewUrl, setPreviewUrl] = useState(null);
    const [bannerText, setBannerText] = useState("");
    const [weddingDetails, setWeddingDetails] = useState({});
    const { showMessage } = useFlashMessage();

    const handleFileChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setSelectedImage(file);
            setPreviewUrl(URL.createObjectURL(file));
        }
    };

    const firstSegment = window.location.pathname
        .split("/")
        .filter((segment) => segment !== "")[0];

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

    const handleUpload = async () => {
        try {
            const formData = new FormData();
            formData.append("cover_photo", selectedImage);
            formData.append("invitation_message", bannerText);

            await axios.post(`/api/upload-banner/${firstSegment}`, formData, {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
            });

            showMessage("Banner updated successfully!", "success");
            getWeddingData(firstSegment);
            setIsModalOpen(false);
        } catch (error) {
            showMessage("Failed to update banner.", "error");
            console.error("Error creating FormData:", error);
        }
    };

    return (
        <>
            {/* Banner Section */}
            <section className="relative w-full h-screen mb-10">
                {/* Banner Image */}
                <img
                    src={
                        weddingDetails.cover_photo ||
                        "/images/default-banner.webp"
                    }
                    alt="Wedding Banner"
                    className="absolute inset-0 w-full h-full object-cover z-0"
                />

                {/* Overlay */}
                <div className="absolute inset-0 bg-black/40 z-10 flex flex-col justify-center items-center text-center px-4">
                    <h1 className="text-white text-4xl md:text-6xl font-playfair font-bold mb-4">
                        {weddingDetails.invitation_message || "Welcome to Our Wedding!"}
                    </h1>

                    {/* ✏️ Edit Button */}
                    <button
                        onClick={() => setIsModalOpen(true)}
                        className="bg-white text-gray-800 px-5 py-2 rounded shadow hover:bg-gray-100 transition text-sm font-semibold"
                    >
                        <i className="fas fa-edit mr-1"></i> Edit Banner
                    </button>
                </div>
            </section>

            {/* Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white p-6 rounded-lg shadow-lg w-96">
                        <h2 className="text-xl font-semibold mb-4">
                            Upload New Banner
                        </h2>

                        <input
                            type="file"
                            accept="image/*"
                            onChange={handleFileChange}
                            className="mb-4"
                        />

                        <div>
                            <input
                                className="w-full p-2 border border-gray-300 rounded mb-4"
                                type="text"
                                value={bannerText}
                                onChange={(e) => setBannerText(e.target.value)}
                                placeholder="Banner text"
                            />
                        </div>

                        {previewUrl && (
                            <div className="mb-4">
                                <img
                                    src={previewUrl}
                                    alt="Preview"
                                    className="w-full h-48 object-cover rounded"
                                />
                            </div>
                        )}

                        <div className="flex justify-end gap-2">
                            <button
                                onClick={() => setIsModalOpen(false)}
                                className="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={handleUpload}
                                disabled={!selectedImage}
                                className="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50"
                            >
                                Upload
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </>
    );
}

if (document.getElementById("banner-editor")) {
    const Index = ReactDOM.createRoot(document.getElementById("banner-editor"));
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <BannerEditor />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
