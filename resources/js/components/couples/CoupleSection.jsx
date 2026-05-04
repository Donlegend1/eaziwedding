import React, { useState, useEffect, useRef } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import { Loader, PlusIcon, TrashIcon } from "lucide-react";
import EditButton from "../Button/EditButton";

const CoupleSection = () => {
    const [coupleModal, setCoupleModal] = useState(false);
    const brideImgfileInputRef = useRef(null);
    const groomImgFileInputRef = useRef(null);
    const { showMessage } = useFlashMessage();

    const [loading, setLoading] = useState(null);
    const [selectedGroomImg, setSelectedGroomImg] = useState(null);
    const [previewGroomImg, setPreviewGroomImg] = useState(null);
    const [selectedBrideImg, setSelectedBrideImg] = useState(null);
    const [previewBrideImg, setPreviewBrideImg] = useState(null);
    const [coupleDetails, setCoupleDetails] = useState({
        groom_name: "",
        bride_name: "",
        bride_bio: "",
        groom_bio: "",
    });

    const [hashTag, setHashTag] = useState("#Dave&Jose");
    const [copied, setCopied] = useState(false);

    const [bioDetails, setBiodetials] = useState({});
    const [timelineModal, setTimelineModal] = useState(false);
    const [hashtagModal, setHashtagModal] = useState(false);
    const [pageLoading, setPageLoading] = useState(false);
    const [loveStories, setLoveStories] = useState([
        {
            title: "",
            date: "",
            description: "",
        },
    ]);

    const [loveStoryList, setLoveStoryList] = useState([]);

    const openCoupleModal = () => {
        setCoupleModal(true);
    };

    const closeCoupleModal = () => {
        setCoupleModal(false);
    };

    const openTimelineModal = () => setTimelineModal(true);
    const closeTimelineModal = () => setTimelineModal(false);

    const openHashtagModal = () => setHashtagModal(true);
    const closeHashtagModal = () => setHashtagModal(false);

    const handleGroomImageChange = (e) => {
        const file = e.target.files[0];
        if (!file) return;

        setSelectedGroomImg(file);
        setPreviewGroomImg(URL.createObjectURL(file));
    };

    const handleBrideImageChange = (e) => {
        const file = e.target.files[0];
        if (!file) return;

        setSelectedBrideImg(file);
        setPreviewBrideImg(URL.createObjectURL(file));
    };
    const firstSegment = (() => {
        const parts = window.location.pathname.split("/").filter(Boolean);
        return parts[0] || "";
    })();

    const isAdmin = Boolean(window.fromAdmin);

    const handleGetCouplesDetails = async () => {
        try {
            setPageLoading(true);
            const response = await axios.get(`/api/wedding/${firstSegment}`);
            setCoupleDetails(response.data);
            setBiodetials(response.data?.couple_details);
            setLoveStoryList(response.data?.couple_details?.love_story);
            // setHashTag(response.data?.couple_details?.hashtag);
        } catch (error) {
            showMessage("Error Details", "error");
        } finally {
            setPageLoading(false);
        }
    };

    useEffect(() => {
        handleGetCouplesDetails();
    }, [firstSegment]);

    const handleUpdateCoupleDetails = async () => {
        try {
            setLoading(true);

            const formData = new FormData();
            if (selectedBrideImg) {
                formData.append("bride_image", selectedBrideImg);
            }
            if (selectedGroomImg) {
                formData.append("groom_image", selectedGroomImg);
            }
            if (coupleDetails.bride_bio) {
                formData.append("bride_bio", coupleDetails.bride_bio);
            }
            if (coupleDetails.groom_bio) {
                formData.append("groom_bio", coupleDetails.groom_bio);
            }

            if (hashTag) {
                formData.append("hashtag", hashTag);
            }

            const response = await axios.post(
                `/api/weddings/couples/${firstSegment}`,
                formData,
                {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                },
            );

            showMessage("Image uploaded successfully", "success");

            closeCoupleModal();
            setPreviewBrideImg(null);
            setPreviewGroomImg(null);
            setSelectedBrideImg(null);
            setSelectedGroomImg(null);

            handleGetCouplesDetails();
        } catch (error) {
            console.error(error);
            showMessage(
                error.response?.data?.message ?? "Failed to upload image",
                "error",
            );
        } finally {
            setLoading(false);
        }
    };

    // Add a new empty story
    const addStory = () => {
        setLoveStories([
            ...loveStories,
            { id: null, title: "", date: "", description: "" },
        ]);
    };

    // Remove a story by index
    const removeStory = (index) => {
        setLoveStories(loveStories.filter((_, i) => i !== index));
    };

    // Update a story by index
    const updateStory = (index, updatedStory) => {
        setLoveStories(
            loveStories.map((s, i) => (i === index ? updatedStory : s)),
        );
    };

    // Save stories (send to backend)
    const saveStories = async () => {
        try {
            await axios.post(`/api/weddings/${firstSegment}/love-stories`, {
                stories: loveStories,
            });
            closeTimelineModal();
            handleGetCouplesDetails();
            showMessage("Story saves", "success");
            setLoveStories([
                {
                    title: "",
                    date: "",
                    description: "",
                },
            ]);
            // Optionally show a flash message
        } catch (err) {
            showMessage(
                err.response?.data?.message ?? "Failed to add story",
                "error",
            );
            console.error(err);
        }
    };

    const deleteStory = async (id) => {
        try {
            await axios.post(`/api/weddings/${firstSegment}/love-story`, {
                id: id,
            });
            handleGetCouplesDetails();
            showMessage("Story removed", "success");

            // Optionally show a flash message
        } catch (err) {
            showMessage(
                err.response?.data?.message ?? "Failed to add story",
                "error",
            );
            console.error(err);
        }
    };

    const handleCopyHashtag = async () => {
        if (!bioDetails?.hashtag) return;

        try {
            await navigator.clipboard.writeText(bioDetails.hashtag);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch (err) {
            console.error("Copy failed", err);
        }
    };
    return (
        <section className="relative py-24 px-6 bg-gradient-to-b from-rose-50 via-white to-rose-50">
            <div className="max-w-6xl mx-auto space-y-28">
                <div className="relative text-center">
                    <div className="mb-16">
                        <h2 className="font-playfair text-4xl md:text-5xl text-gray-800">
                            Meet The Couple
                        </h2>
                        <div className="mt-4 mx-auto h-px w-24 bg-gradient-to-r from-transparent via-rose-400 to-transparent"></div>
                        {isAdmin && (
                            <div className="absolute top-0 right-0">
                                <EditButton onClick={openCoupleModal} />
                            </div>
                        )}
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                        {/* Groom */}
                        <div className="group">
                            <div className="relative w-72 h-72 mx-auto">
                                <div className="absolute inset-0 rounded-full bg-gradient-to-br from-rose-200 to-pink-100 blur-xl opacity-50 group-hover:opacity-70 transition"></div>
                                <img
                                    src={bioDetails.groom_image}
                                    alt={coupleDetails.groom_name}
                                    className="relative w-full h-full rounded-full object-cover shadow-2xl border-4 border-white"
                                />
                            </div>
                            <h3 className="mt-8 text-2xl font-semibold text-gray-800">
                                {coupleDetails.groom_name}
                            </h3>
                            <p className="mt-4 text-gray-600 leading-relaxed max-w-md mx-auto">
                                {bioDetails.groom_bio}
                            </p>
                        </div>

                        {/* Bride */}
                        <div className="group">
                            <div className="relative w-72 h-72 mx-auto">
                                <div className="absolute inset-0 rounded-full bg-gradient-to-br from-rose-200 to-pink-100 blur-xl opacity-50 group-hover:opacity-70 transition"></div>
                                <img
                                    src={bioDetails.bride_image}
                                    alt={coupleDetails.bride_name}
                                    className="relative w-full h-full rounded-full object-cover shadow-2xl border-4 border-white"
                                />
                            </div>
                            <h3 className="mt-8 text-2xl font-semibold text-gray-800">
                                {coupleDetails.bride_name}
                            </h3>
                            <p className="mt-4 text-gray-600 leading-relaxed max-w-md mx-auto">
                                {bioDetails.bride_bio}
                            </p>
                        </div>
                    </div>
                </div>
                <div className="relative">
                    <div className="text-center mb-16">
                        <h2 className="font-playfair text-4xl md:text-5xl text-gray-800">
                            Our Love Story
                        </h2>
                        <div className="mt-4 mx-auto h-px w-24 bg-gradient-to-r from-transparent via-rose-400 to-transparent"></div>
                        {isAdmin && (
                            <div className="absolute top-0 right-0">
                                <EditButton onClick={openTimelineModal} />
                            </div>
                        )}
                    </div>

                    {loveStoryList.length > 0 ? (
                        <div className="relative border-l-2 border-rose-200 pl-10 space-y-12">
                            {loveStoryList.map((event, idx) => (
                                <div key={idx} className="relative group">
                                    {/* Timeline Dot */}
                                    <div className="absolute -left-[22px] top-2 w-5 h-5 rounded-full bg-rose-400 border-4 border-white shadow-md"></div>

                                    <div className="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                                        <div className="flex justify-between items-start">
                                            <div>
                                                <h4 className="text-xl font-semibold text-gray-800">
                                                    {event.title}
                                                </h4>
                                                <p className="text-sm text-rose-500 mt-1">
                                                    {event.date}
                                                </p>
                                            </div>

                                            {isAdmin && (
                                                <button
                                                    onClick={() =>
                                                        deleteStory(event.id)
                                                    }
                                                    className="text-red-400 hover:text-red-600"
                                                >
                                                    <TrashIcon className="w-5 h-5" />
                                                </button>
                                            )}
                                        </div>

                                        <p className="mt-4 text-gray-600 leading-relaxed">
                                            {event.description}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <p className="text-center text-gray-500 italic">
                            No love stories added yet.
                        </p>
                    )}
                </div>

                <div className="relative text-center bg-white rounded-3xl shadow-xl p-14 border border-rose-100">
                    {isAdmin && (
                        <div className="absolute top-6 right-6">
                            <EditButton onClick={openHashtagModal} />
                        </div>
                    )}

                    <h2 className="font-playfair text-3xl md:text-4xl text-gray-800">
                        Share The Moments
                    </h2>

                    <p className="mt-4 text-gray-600">
                        Use our official hashtag when posting your beautiful
                        memories
                    </p>

                    {/* Copy Container */}
                    <div className="mt-8 flex items-center justify-center">
                        <div
                            onClick={handleCopyHashtag}
                            className="group cursor-pointer inline-flex items-center gap-4 bg-rose-50 hover:bg-rose-100 transition px-8 py-4 rounded-2xl border border-rose-200 shadow-sm"
                        >
                            <span className="text-3xl md:text-4xl font-bold text-rose-500 tracking-widest">
                                {bioDetails?.hashtag}
                            </span>

                            {/* Copy Icon */}
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                className="w-6 h-6 text-rose-400 group-hover:text-rose-600 transition"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                strokeWidth={1.8}
                            >
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    d="M8 16h8M8 12h8m-6 8h6a2 2 0 002-2V6a2 2 0 00-2-2h-6m-4 4h6a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V10a2 2 0 012-2z"
                                />
                            </svg>
                        </div>
                    </div>

                    {/* Feedback */}
                    {copied && (
                        <p className="mt-4 text-sm text-green-600 font-medium animate-fadeIn">
                            Copied to clipboard ✓
                        </p>
                    )}
                </div>
            </div>
            {coupleModal && (
                <div className="fixed inset-0 z-50 bg-black/70 flex items-start justify-center py-10 px-4 overflow-auto">
                    <div className="w-full max-w-5xl bg-white rounded-2xl shadow-xl p-8 relative">
                        {/* Header */}
                        <div className="flex items-center justify-between mb-6">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Edit Couple Details
                            </h2>
                            <button
                                onClick={closeCoupleModal}
                                className="text-gray-400 hover:text-gray-600 text-2xl"
                            >
                                ×
                            </button>
                        </div>

                        {/* Bride & Groom Side by Side */}
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {/* Bride */}
                            <div>
                                <h3 className="font-semibold text-pink-600 mb-3">
                                    Bride Details
                                </h3>
                                <input
                                    type="text"
                                    placeholder="Bride Name"
                                    value={coupleDetails.bride_name}
                                    onChange={(e) =>
                                        setCoupleDetails({
                                            ...coupleDetails,
                                            bride_name: e.target.value,
                                        })
                                    }
                                    className="w-full mb-3 rounded-lg border px-3 py-2"
                                />
                                <textarea
                                    placeholder="Bride Bio"
                                    rows={4}
                                    defaultValue={bioDetails.bride_bio}
                                    onChange={(e) =>
                                        setCoupleDetails({
                                            ...coupleDetails,
                                            bride_bio: e.target.value,
                                        })
                                    }
                                    className="w-full rounded-lg border px-3 py-2 mb-3"
                                />
                                {/* Bride Image */}
                                <div>
                                    {previewBrideImg ? (
                                        <div
                                            onClick={() =>
                                                brideImgfileInputRef.current?.click()
                                            }
                                            className="relative h-48 w-full cursor-pointer group"
                                        >
                                            <img
                                                src={previewBrideImg}
                                                className="h-full w-full object-cover rounded-lg border"
                                            />
                                            <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg">
                                                <span className="text-white text-sm">
                                                    Change image
                                                </span>
                                            </div>
                                            <input
                                                ref={brideImgfileInputRef}
                                                type="file"
                                                accept="image/*"
                                                onChange={
                                                    handleBrideImageChange
                                                }
                                                className="hidden"
                                            />
                                        </div>
                                    ) : (
                                        <label className="flex h-48 cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed text-gray-500">
                                            Click to upload image
                                            <input
                                                type="file"
                                                accept="image/*"
                                                onChange={
                                                    handleBrideImageChange
                                                }
                                                className="hidden"
                                            />
                                        </label>
                                    )}
                                </div>
                            </div>

                            {/* Groom */}
                            <div>
                                <h3 className="font-semibold text-pink-600 mb-3">
                                    Groom Details
                                </h3>
                                <input
                                    type="text"
                                    placeholder="Groom Name"
                                    value={coupleDetails.groom_name}
                                    onChange={(e) =>
                                        setCoupleDetails({
                                            ...coupleDetails,
                                            groom_name: e.target.value,
                                        })
                                    }
                                    className="w-full mb-3 rounded-lg border px-3 py-2"
                                />
                                <textarea
                                    placeholder="Groom Bio"
                                    rows={4}
                                    defaultValue={bioDetails.groom_bio}
                                    onChange={(e) =>
                                        setCoupleDetails({
                                            ...coupleDetails,
                                            groom_bio: e.target.value,
                                        })
                                    }
                                    className="w-full rounded-lg border px-3 py-2 mb-3"
                                />
                                {/* Groom Image */}
                                <div>
                                    {previewGroomImg ? (
                                        <div
                                            onClick={() =>
                                                groomImgFileInputRef.current?.click()
                                            }
                                            className="relative h-48 w-full cursor-pointer group"
                                        >
                                            <img
                                                src={previewGroomImg}
                                                className="h-full w-full object-cover rounded-lg border"
                                            />
                                            <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg">
                                                <span className="text-white text-sm">
                                                    Change image
                                                </span>
                                            </div>
                                            <input
                                                ref={groomImgFileInputRef}
                                                type="file"
                                                accept="image/*"
                                                onChange={
                                                    handleGroomImageChange
                                                }
                                                className="hidden"
                                            />
                                        </div>
                                    ) : (
                                        <label className="flex h-48 cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed text-gray-500">
                                            Click to upload image
                                            <input
                                                type="file"
                                                accept="image/*"
                                                onChange={
                                                    handleGroomImageChange
                                                }
                                                className="hidden"
                                            />
                                        </label>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Actions */}
                        <div className="flex justify-end gap-3 mt-6">
                            <button
                                onClick={handleUpdateCoupleDetails}
                                className="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white"
                            >
                                {loading ? <Loader /> : "Save Changes"}
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {timelineModal && (
                <div className="fixed inset-0 z-50 bg-black/70 flex items-center justify-center px-4 overflow-auto py-10">
                    <div className="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-6 relative">
                        {/* Header */}
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Edit Love Story
                            </h2>
                            <button
                                onClick={closeTimelineModal}
                                className="text-gray-400 hover:text-gray-600 text-xl"
                            >
                                ×
                            </button>
                        </div>

                        {/* Love Stories List */}
                        <div className="space-y-4">
                            {loveStories.map((story, index) => (
                                <div
                                    key={story.id || index}
                                    className="border p-3 rounded-lg relative"
                                >
                                    <input
                                        type="text"
                                        placeholder="Story title"
                                        value={story.title}
                                        onChange={(e) =>
                                            updateStory(index, {
                                                ...story,
                                                title: e.target.value,
                                            })
                                        }
                                        className="w-full rounded-lg border px-3 py-2 mb-2"
                                    />

                                    <input
                                        type="date"
                                        value={story.date}
                                        onChange={(e) =>
                                            updateStory(index, {
                                                ...story,
                                                date: e.target.value,
                                            })
                                        }
                                        className="w-full rounded-lg border px-3 py-2 mb-2"
                                    />

                                    <textarea
                                        placeholder="Story description"
                                        rows={3}
                                        value={story.description}
                                        onChange={(e) =>
                                            updateStory(index, {
                                                ...story,
                                                description: e.target.value,
                                            })
                                        }
                                        className="w-full rounded-lg border px-3 py-2 mb-2"
                                    />

                                    {/* Remove button at the bottom */}
                                    {index > 0 && (
                                        <div className="flex justify-end mt-2">
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    removeStory(index)
                                                }
                                                className="text-red-500 hover:text-red-700"
                                                title="Remove Story"
                                            >
                                                <TrashIcon className="w-5 h-5" />
                                            </button>
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>

                        {/* Add New Story Button */}
                        <div className="flex justify-start mt-3">
                            <button
                                type="button"
                                onClick={addStory}
                                className="flex items-center gap-2 text-green-600 font-semibold"
                            >
                                <PlusIcon className="w-5 h-5" /> Add Story
                            </button>
                        </div>

                        {/* Save Button */}
                        <div className="flex justify-end mt-6">
                            <button
                                onClick={saveStories}
                                className="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white"
                            >
                                Save Story
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {hashtagModal && (
                <div className="fixed inset-0 z-50 bg-black/70 flex items-center justify-center px-4">
                    <div className="w-full max-w-sm bg-white rounded-2xl shadow-xl p-6 relative text-center">
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Edit Hashtag
                            </h2>
                            <button
                                onClick={closeHashtagModal}
                                className="text-gray-400 hover:text-gray-600 text-xl"
                            >
                                ×
                            </button>
                        </div>

                        <input
                            type="text"
                            placeholder="#WeddingHashtag"
                            defaultValue={bioDetails?.hashtag}
                            onChange={(e) => setHashTag(e.target.value)}
                            className="w-full rounded-lg border px-3 py-2 text-center text-lg"
                        />
                        <div className="flex justify-end mt-6">
                            <button
                                className="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white"
                                onClick={handleUpdateCoupleDetails}
                            >
                                {loading ? <Loader /> : "Save"}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </section>
    );
};

export default CoupleSection;

if (document.getElementById("couple-section")) {
    const Index = ReactDOM.createRoot(
        document.getElementById("couple-section"),
    );
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <CoupleSection />
            </FlashMessageProvider>
        </React.StrictMode>,
    );
}
