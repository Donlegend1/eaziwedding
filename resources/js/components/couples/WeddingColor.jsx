import React, { useState, useEffect } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";

const WeddingColor = () => {
    const predefinedColors = [
        "#F44336",
        "#E91E63",
        "#9C27B0",
        "#673AB7",
        "#3F51B5",
        "#2196F3",
        "#03A9F4",
        "#00BCD4",
        "#009688",
        "#4CAF50",
        "#8BC34A",
        "#CDDC39",
        "#FFEB3B",
        "#FFC107",
        "#FF9800",
        "#FF5722",
        "#795548",
        "#607D8B",
        "#000000",
        "#FFFFFF",
    ];

    const [selected, setSelected] = useState([]);
    const [customColor, setCustomColor] = useState("");
    const [loading, setLoading] = useState(false);
    const [weddingColors, setWeddingColors] = useState({});
    const { showMessage } = useFlashMessage();

    const firstSegment = (() => {
        const parts = window.location.pathname.split("/").filter(Boolean);
        return parts[0] || "";
    })();

    const toggleColor = (color) => {
        if (selected.includes(color)) {
            setSelected(selected.filter((c) => c !== color));
        } else if (selected.length < 4) {
            setSelected([...selected, color]);
        } else {
            showMessage("You can only select up to 4 colors.", "error");
        }
    };

    const addCustomColor = () => {
        if (!customColor) return;

        if (selected.includes(customColor)) {
            setCustomColor("");
            return;
        }

        if (selected.length < 4) {
            setSelected([...selected, customColor]);
            setCustomColor("");
        } else {
            showMessage("You can only select up to 4 colors.", "error");
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            setLoading(true);
            const response = await axios.post(
                `/api/wedding/colors/${firstSegment}`,
                {
                    primary_color: selected[0],
                    secondary_color: selected[1],
                    tertiary_color: selected[2],
                    other_color: selected[3],
                }
            );

            showMessage("Colors added successfully", "success");
            handleGetWeddingColors();
            setSelected([]);
        } catch (error) {
            console.error(":", error);
            showMessage("Error saving Colors", "error");
        } finally {
            setLoading(false);
        }
    };

    const handleGetWeddingColors = async () => {
        try {
            setLoading(true);
            const response = await axios.get(
                `/api/wedding/colors/${firstSegment}`
            );
            setWeddingColors(response.data);
        } catch (error) {
            console.error("Error fetching Wedding Colours:", error);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        handleGetWeddingColors();
    }, []);

    return (
        <form
            onSubmit={handleSubmit}
            className="py-12 px-6 bg-gray-50 flex flex-col items-center space-y-10"
        >
            {/* Current Colors */}
            <div className="w-full max-w-md bg-white p-6 rounded-2xl shadow-md">
                <h3 className="text-lg font-semibold text-gray-800 mb-4">
                    🌈 Current Wedding Colors
                </h3>
                <div className="grid grid-cols-2 gap-4">
                    {/* Primary */}
                    <div className="flex items-center justify-between">
                        <span className="text-gray-600">Primary:</span>
                        <div
                            style={{
                                backgroundColor: weddingColors?.primary_color,
                            }}
                            className="w-8 h-8 rounded-full border border-gray-300 shadow"
                            title={weddingColors?.primary_color}
                        />
                    </div>

                    {/* Secondary */}
                    <div className="flex items-center justify-between">
                        <span className="text-gray-600">Secondary:</span>
                        <div
                            style={{
                                backgroundColor: weddingColors?.secondary_color,
                            }}
                            className="w-8 h-8 rounded-full border border-gray-300 shadow"
                            title={weddingColors?.secondary_color}
                        />
                    </div>

                    {/* Tertiary */}
                    <div className="flex items-center justify-between">
                        <span className="text-gray-600">Tertiary:</span>
                        <div
                            style={{
                                backgroundColor: weddingColors?.tertiary_color,
                            }}
                            className="w-8 h-8 rounded-full border border-gray-300 shadow"
                            title={weddingColors?.tertiary_color}
                        />
                    </div>

                    {/* Other */}
                    <div className="flex items-center justify-between">
                        <span className="text-gray-600">Other:</span>
                        <div
                            style={{
                                backgroundColor: weddingColors?.other_color,
                            }}
                            className="w-8 h-8 rounded-full border border-gray-300 shadow"
                            title={weddingColors?.other_color}
                        />
                    </div>
                </div>
            </div>

            {/* Color Picker Section */}
            <div className="w-full max-w-3xl bg-white p-8 rounded-2xl shadow-md space-y-8">
                <h2 className="text-2xl font-semibold text-pink-700 font-playfair text-center">
                    🎨 Choose Your Wedding Colors
                </h2>

                {/* Predefined Colors */}
                <div className="flex flex-wrap justify-center gap-3">
                    {predefinedColors.map((color) => (
                        <div
                            key={color}
                            style={{ backgroundColor: color }}
                            onClick={() => toggleColor(color)}
                            className={`w-10 h-10 rounded-full cursor-pointer transition-all duration-200 hover:scale-110 ${
                                selected.includes(color)
                                    ? "ring-4 ring-pink-600"
                                    : ""
                            }`}
                            title={color}
                        />
                    ))}
                </div>

                {/* Custom Color Input */}
                <div className="flex flex-col items-center gap-2">
                    <label className="text-sm font-medium">
                        Add a custom color (HEX):
                    </label>
                    <div className="flex items-center gap-2">
                        <input
                            type="color"
                            value={customColor}
                            onChange={(e) => setCustomColor(e.target.value)}
                            className="w-10 h-10 border rounded-lg cursor-pointer"
                        />
                        <input
                            type="text"
                            value={customColor}
                            onChange={(e) => setCustomColor(e.target.value)}
                            placeholder="#AABBCC"
                            className="border px-3 py-1 rounded-md w-32 text-sm"
                        />
                        <button
                            type="button"
                            onClick={addCustomColor}
                            className="bg-pink-600 text-white text-sm px-3 py-1 rounded hover:bg-pink-700 transition"
                        >
                            Add Color
                        </button>
                    </div>
                </div>

                {/* Selected Preview */}
                <div className="mt-8">
                    <h3 className="text-lg font-medium mb-2 text-center">
                        Your Selected Colors
                    </h3>
                    <div className="flex flex-wrap justify-center gap-4">
                        {selected.map((color, index) => (
                            <div
                                key={index}
                                style={{ backgroundColor: color }}
                                className="w-10 h-10 rounded-full border border-gray-300 shadow"
                                title={color}
                            />
                        ))}
                    </div>
                    {selected.length === 0 && (
                        <p className="mt-2 text-sm text-gray-500 text-center">
                            No color selected yet.
                        </p>
                    )}
                </div>

                {/* Hidden Input */}
                <input
                    type="hidden"
                    name="colors"
                    value={JSON.stringify(selected)}
                />

                <div className="mt-6 text-center">
                    <button
                        disabled={loading}
                        type="submit"
                        className="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 disabled:opacity-50"
                    >
                        {loading ? "Updating Colors..." : "Save Colors"}
                    </button>
                </div>
            </div>
        </form>
    );
};

export default WeddingColor;

if (document.getElementById("wedding-color")) {
    const Index = ReactDOM.createRoot(document.getElementById("wedding-color"));
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <WeddingColor />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
