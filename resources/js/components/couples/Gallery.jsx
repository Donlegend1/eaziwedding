import React, { useState, useEffect, useRef } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import { Loader } from "lucide-react";

export default function Gallery() {
    const [activeIndex, setActiveIndex] = useState(null);
    const [loading, setLoading] = useState(null);
    const [images, setImages] = useState([]);
    const [addGalleryModal, setAddGalleryModal] = useState(false);
    const { showMessage } = useFlashMessage();
    const [pageLoading, setPageLoading] = useState(false);

    const [selectedImage, setSelectedImage] = useState(null);
    const [preview, setPreview] = useState(null);
    const [category, setCategory] = useState("");
    const fileInputRef = useRef(null);
    const [deleteModal, setDeleteModal] = useState(false);
    const [selectedGallery, setSelectedGallery] = useState({});
    const close = () => setActiveIndex(null);
    const prev = () => setActiveIndex((i) => (i > 0 ? i - 1 : i));
    const next = () =>
        setActiveIndex((i) => (i < images.length - 1 ? i + 1 : i));

    const openAddGalleryModal = () => {
        setAddGalleryModal(true);
    };

    const closeAddGalleryModal = () => {
        setAddGalleryModal(false);
        setSelectedImage(null);
        setPreview(null);
        setCategory("");
    };

    const openShowDeleteModal = (gallery) => {
        setSelectedGallery(gallery);
        setDeleteModal(true);
    };

    const closeShowDeleteModal = () => {
        setSelectedGallery({});
        setDeleteModal(false);
    };
    const firstSegment = (() => {
        const parts = window.location.pathname.split("/").filter(Boolean);
        return parts[0] || "";
    })();

    const isAdmin = Boolean(window.fromAdmin);

    const handleGetImages = async () => {
        try {
            setPageLoading(true);
            const response = await axios.get(
                `/api/wedding/gallery/${firstSegment}`
            );
            setImages(response.data);
        } catch (error) {
            console.error("Error fetching posts:", error);
            showMessage("Error fetching posts", "error");
        } finally {
            setPageLoading(false);
        }
    };

    useEffect(() => {
        handleGetImages();
    }, []);

    const handleImageChange = (e) => {
        const file = e.target.files[0];
        if (!file) return;

        setSelectedImage(file);
        setPreview(URL.createObjectURL(file));
    };

    const handleUploadGallery = async () => {
        if (!selectedImage || !category) return;

        try {
            setLoading(true);

            const formData = new FormData();
            formData.append("image", selectedImage);
            formData.append("category", category);

            const response = await axios.post(
                `/api/wedding/gallery/${firstSegment}`,
                formData,
                {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                }
            );

            showMessage("Image uploaded successfully", "success");

            closeAddGalleryModal();
            setPreview(null);
            setSelectedImage(null);
            setCategory("");

            handleGetImages();
        } catch (error) {
            console.error(error);
            showMessage(
                error.response?.data?.message ?? "Failed to upload image",
                "error"
            );
        } finally {
            setLoading(false);
        }
    };

    const handleDeleteGallery = async () => {
        if (!selectedGallery) return;

        setLoading(true);
        try {
            await axios.delete(`/api/wedding/gallery/${selectedGallery.id}`);
            showMessage("Image deleted successfully", "success");
            handleGetImages();
            closeShowDeleteModal();
        } catch (err) {
            console.error(err);
            showMessage("Failed to delete image", "error");
        } finally {
            setLoading(false);
        }
    };

    return (
        <>
            {pageLoading ? (
                <div className="flex h-full items-center justify-center text-center mt-5">
                    <Loader />
                </div>
            ) : (
                <div className="w-full my-14 mx-5">
                    {/* Heading */}
                    <div className="text-center mb-8">
                        <h2 className="text-sm tracking-[0.35em] text-gray-500 uppercase mb-2">
                            Memories
                        </h2>
                        <h1 className="text-3xl md:text-4xl font-semibold text-gray-900">
                            Image Gallery
                        </h1>
                        <div className="mt-4 mx-auto h-px w-20 bg-gray-300"></div>

                        {isAdmin && (
                            <div className="flex justify-end mb-4">
                                <button
                                    onClick={openAddGalleryModal}
                                    className="inline-flex items-center gap-2 rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white shadow-sm
                           hover:bg-black/90 focus:outline-none focus:ring-2 focus:ring-black/40"
                                >
                                    + Add Image
                                </button>
                            </div>
                        )}
                    </div>

                    {/* Grid */}
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-[2px]">
                        {images.map((gallery, i) => (
                            <div
                                key={i}
                                className="relative group overflow-hidden"
                            >
                                <button
                                    onClick={() => setActiveIndex(i)}
                                    className="w-full h-full"
                                >
                                    <img
                                        src={gallery.image_path}
                                        alt={
                                            gallery.category ?? `Photo ${i + 1}`
                                        }
                                        className="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    />
                                </button>

                                {/* Hover overlay */}
                                <div
                                    className="absolute cursor-pointer inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                                    onClick={() => setActiveIndex(i)}
                                >
                                    <span className="text-white text-sm tracking-widest uppercase">
                                        View
                                    </span>
                                </div>

                                {/* Admin controls */}
                                {isAdmin && (
                                    <div className="absolute top-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                        <button
                                            onClick={() =>
                                                openShowDeleteModal(gallery)
                                            }
                                            className="bg-red-600 hover:bg-red-700 text-white rounded-full p-2 shadow"
                                        >
                                            🗑
                                        </button>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>

                    {/* Lightbox */}
                    {activeIndex !== null && (
                        <div className="fixed inset-0 z-50 bg-black/90 flex items-center justify-center">
                            {/* Close */}
                            <button
                                onClick={close}
                                className="absolute top-6 right-6 text-white text-3xl hover:opacity-70"
                            >
                                ×
                            </button>

                            {/* Prev */}
                            {activeIndex > 0 && (
                                <button
                                    onClick={prev}
                                    className="absolute left-6 text-white text-5xl hover:opacity-70"
                                >
                                    ‹
                                </button>
                            )}

                            {/* Image */}
                            <div className="max-w-6xl w-full px-6">
                                <img
                                    src={images[activeIndex].image_path}
                                    alt={images[activeIndex].category}
                                    className="mx-auto max-h-[85vh] object-contain"
                                />
                                <div className="text-center text-gray-300 mt-4 text-sm tracking-wide">
                                    {activeIndex + 1} / {images.length}
                                </div>
                            </div>

                            {/* Next */}
                            {activeIndex < images.length - 1 && (
                                <button
                                    onClick={next}
                                    className="absolute right-6 text-white text-5xl hover:opacity-70"
                                >
                                    ›
                                </button>
                            )}
                        </div>
                    )}

                    {addGalleryModal && (
                        <div className="fixed inset-0 z-50 bg-black/70 flex items-center justify-center px-4">
                            <div className="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 relative">
                                {/* Header */}
                                <div className="flex items-center justify-between mb-4">
                                    <h2 className="text-lg font-semibold text-gray-900">
                                        Add Gallery Image
                                    </h2>
                                    <button
                                        onClick={closeAddGalleryModal}
                                        className="text-gray-400 hover:text-gray-600 text-xl"
                                    >
                                        ×
                                    </button>
                                </div>
                                {/* Image preview */}
                                <div className="mb-4">
                                    {preview ? (
                                        <div
                                            onClick={() =>
                                                fileInputRef.current?.click()
                                            }
                                            className="relative h-48 w-full cursor-pointer group"
                                        >
                                            <img
                                                src={preview}
                                                alt="Preview"
                                                className="h-full w-full object-cover rounded-lg border"
                                            />

                                            {/* Overlay */}
                                            <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg">
                                                <span className="text-white text-sm font-medium">
                                                    Change image
                                                </span>
                                            </div>

                                            {/* Hidden input */}
                                            <input
                                                ref={fileInputRef}
                                                type="file"
                                                accept="image/*"
                                                onChange={handleImageChange}
                                                className="hidden"
                                            />
                                        </div>
                                    ) : (
                                        <label className="flex h-48 cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 text-gray-500 hover:border-primary">
                                            <span className="text-sm">
                                                Click to upload image
                                            </span>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                onChange={handleImageChange}
                                                className="hidden"
                                            />
                                        </label>
                                    )}
                                </div>

                                {/* Category */}
                                <div className="mb-4">
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Category
                                    </label>
                                    <select
                                        value={category}
                                        onChange={(e) =>
                                            setCategory(e.target.value)
                                        }
                                        className="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"
                                    >
                                        <option value="">
                                            Select category
                                        </option>
                                        <option value="traditional">
                                            Traditional
                                        </option>
                                        <option value="white">
                                            White Wedding
                                        </option>
                                        <option value="reception">
                                            Reception
                                        </option>
                                    </select>
                                </div>

                                {/* Actions */}
                                <div className="flex justify-end gap-3 mt-6">
                                    <button
                                        disabled={
                                            !selectedImage ||
                                            !category ||
                                            loading
                                        }
                                        onClick={handleUploadGallery}
                                        className="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white
                              disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        {loading ? <Loader /> : "Upload"}
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {deleteModal && (
                        <div className="fixed inset-0 z-50 bg-black/50 flex items-center justify-center px-4">
                            <div className="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 relative animate-fadeIn">
                                {/* Header */}
                                <div className="flex items-center justify-between mb-4">
                                    <h2 className="text-lg font-semibold text-gray-900">
                                        Remove Gallery Image
                                    </h2>
                                    <button
                                        onClick={closeShowDeleteModal}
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
                                            delete
                                        </span>{" "}
                                        this image. This action cannot be
                                        undone.
                                    </p>
                                </div>

                                {/* Actions */}
                                <div className="flex justify-end gap-3 mt-6">
                                    <button
                                        onClick={closeShowDeleteModal}
                                        className="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        onClick={handleDeleteGallery}
                                        className="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        {loading ? <Loader /> : "Delete"}
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            )}
        </>
    );
}

if (document.getElementById("gallery")) {
    const Index = ReactDOM.createRoot(document.getElementById("gallery"));
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <Gallery />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
