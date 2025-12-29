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

    // const timeline = [
    //     {
    //         title: "💌 First Message — March 2021",
    //         desc: 'A simple "Hi" on Instagram became the start of everything.',
    //     },
    //     {
    //         title: "🎡 First Date — April 2021",
    //         desc: "We met at Lekki Conservation Centre and walked the canopy hand-in-hand.",
    //     },
    //     {
    //         title: "💍 Proposal — December 2023",
    //         desc: "Kunle popped the question under the stars in Zanzibar. Joy said yes!",
    //     },
    // ];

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
                }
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
                "error"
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
            loveStories.map((s, i) => (i === index ? updatedStory : s))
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
                "error"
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
                "error"
            );
            console.error(err);
        }
    };

    return (
        <section className="bg-pink-50 py-16 px-6">
            <div className="max-w-6xl mx-auto space-y-20">
                {/* 💑 Bride & Groom Bios */}
                <div className="bg-white rounded-xl shadow-lg p-8 relative">
                    <h2 className="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
                        <i className="fas fa-user-friends mr-3 text-pink-500"></i>{" "}
                        Meet the Couple{" "}
                        {isAdmin && <EditButton onClick={openCoupleModal} />}
                    </h2>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-10 mt-4">
                        <div>
                            <img
                                src={bioDetails.groom_image}
                                alt={coupleDetails.groom_name}
                                className="w-full h-80 rounded-lg shadow-md mb-4 object-contain"
                            />
                            <h3 className="text-xl font-semibold text-pink-600">
                                {coupleDetails.groom_name}
                            </h3>
                            <p className="text-gray-700">
                                {bioDetails.groom_bio}
                            </p>
                        </div>

                        <div>
                            <img
                                src={bioDetails.bride_image}
                                alt={coupleDetails.bride_name}
                                className="w-full h-80 rounded-lg shadow-md mb-4 object-contain"
                            />
                            <h3 className="text-xl font-semibold text-pink-600">
                                {coupleDetails.bride_name}
                            </h3>
                            <p className="text-gray-700">
                                {bioDetails.bride_bio}
                            </p>
                        </div>
                    </div>
                </div>

                {/* 🕰️ Love Story Timeline */}
                <div className="bg-white rounded-xl shadow-lg p-8 relative">
                    <h2 className="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
                        <i className="fas fa-heartbeat mr-3 text-pink-500"></i>{" "}
                        Our Love Story{" "}
                        {isAdmin && <EditButton onClick={openTimelineModal} />}
                    </h2>

                    <div className="border-l-4 border-pink-300 pl-6 space-y-6">
                        {loveStoryList.length > 0 ? (
                            loveStoryList.map((event, idx) => (
                                <div key={idx} className="relative">
                                    <div className="flex items-center justify-between">
                                        <h4 className="text-lg font-bold text-pink-600">
                                            {event.title}
                                        </h4>
                                        {isAdmin && (
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    deleteStory(event.id)
                                                }
                                                className="text-red-500 hover:text-red-700"
                                                title="Remove Story"
                                            >
                                                <TrashIcon className="w-5 h-5" />
                                            </button>
                                        )}
                                    </div>
                                    <p className="text-sm text-gray-500 mb-1">
                                        {event.date}
                                    </p>
                                    <p className="text-gray-700">
                                        {event.description}
                                    </p>
                                </div>
                            ))
                        ) : (
                            <p className="text-gray-500 italic">
                                No love stories added yet.
                            </p>
                        )}
                    </div>
                </div>

                {/* 🔗 Social Media Hashtag */}
                <div className="bg-white rounded-xl shadow-lg p-8 relative text-center">
                    <h2 className="text-2xl font-playfair text-pink-700 mb-2">
                        <i className="fas fa-hashtag text-pink-500 mr-2"></i>{" "}
                        Join the Celebration Online{" "}
                        {isAdmin && <EditButton onClick={openHashtagModal} />}
                    </h2>
                    <p className="text-xl text-pink-600 mt-4">
                        Use our official hashtag to tag your photos:
                    </p>
                    <h3 className="text-3xl mt-2 font-bold text-gray-800 tracking-wide">
                        {bioDetails?.hashtag}
                    </h3>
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
        document.getElementById("couple-section")
    );
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <CoupleSection />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
