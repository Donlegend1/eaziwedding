import React, { useState, useRef, useEffect } from "react";
import ReactDOM from "react-dom/client";
import {
    LoadScript,
    GoogleMap,
    Marker,
    StandaloneSearchBox,
    DirectionsRenderer,
} from "@react-google-maps/api";
import { Loader, MapPin, Search, Save, Navigation } from "lucide-react";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import axios from "axios";

const libraries = ["places"];
const mapContainerStyle = { height: "400px", width: "100%" };
const GOOGLE_MAPS_API_KEY = import.meta.env.VITE_GOOGLE_MAPS_API_KEY;

const DEFAULT_LOCATION = {
    lat: 9.072264, // Abuja
    lng: 7.491302,
};

const VenueLocation = () => {
    const [position, setPosition] = useState(null);
    const [directions, setDirections] = useState(null);
    const [showSearchModal, setShowSearchModal] = useState(false);
    const [loading, setLoading] = useState(false);
    const [pageLoading, setPageLoading] = useState(false);
    const [searchInput, setSearchInput] = useState("");
    const [selectedAddress, setSelectedAddress] = useState("");
    const [isGeocoding, setIsGeocoding] = useState(false);

    const searchBoxRef = useRef(null);
    const inputRef = useRef(null);

    const { showMessage } = useFlashMessage();

    const isAdmin = Boolean(window.fromAdmin);

    const firstSegment = (() => {
        const parts = window.location.pathname.split("/").filter(Boolean);
        return parts[0] || "";
    })();

    const getBrowserLocation = () =>
        new Promise((resolve, reject) => {
            if (!navigator.geolocation) return reject();
            navigator.geolocation.getCurrentPosition(
                (pos) =>
                    resolve({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                    }),
                () => reject()
            );
        });

    const handleGetMapLocation = async () => {
        try {
            setPageLoading(true);

            const { data } = await axios.get(`/api/wedding/${firstSegment}`);

            // 1️⃣ Saved venue location
            if (data?.venue_lat && data?.venue_lng) {
                setPosition({
                    lat: Number(data.venue_lat),
                    lng: Number(data.venue_lng),
                });
                return;
            }

            // 2️⃣ Browser location
            try {
                const userLocation = await getBrowserLocation();
                setPosition(userLocation);
            } catch {
                setPosition(DEFAULT_LOCATION);
            }
        } catch {
            showMessage("Failed to load venue location", "error");
            setPosition(DEFAULT_LOCATION);
        } finally {
            setPageLoading(false);
        }
    };

    useEffect(() => {
        handleGetMapLocation();
    }, []);

    const reverseGeocode = (lat, lng) => {
        if (!window.google?.maps?.Geocoder) return;

        setIsGeocoding(true);
        const geocoder = new window.google.maps.Geocoder();
        const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };

        geocoder.geocode({ location: latlng }, (results, status) => {
            if (status === "OK") {
                if (results[0]) {
                    setSelectedAddress(results[0].formatted_address);
                } else {
                    setSelectedAddress("No address found");
                }
            } else {
                setSelectedAddress("Error: " + status);
            }
            setIsGeocoding(false);
        });
    };

    useEffect(() => {
        if (position) {
            reverseGeocode(position.lat, position.lng);
        }
    }, [position?.lat, position?.lng]);


    const handleSave = async () => {
        if (!position || !isAdmin) return;

        try {
            setLoading(true);

            const formData = new FormData();
            formData.append("venue_lat", position.lat);
            formData.append("venue_lng", position.lng);

            await axios.post(`/api/weddings/${firstSegment}`, formData);

            showMessage("Venue location saved", "success");
        } catch (e) {
            showMessage("Failed to save location", "error");
        } finally {
            setLoading(false);
        }
    };


    const onPlacesChanged = () => {
        const box = searchBoxRef.current;
        if (!box) return;

        const places = box.getPlaces();
        if (places?.[0]?.geometry?.location) {
            const loc = places[0].geometry.location;
            setPosition({ lat: loc.lat(), lng: loc.lng() });
        }
        setShowSearchModal(false);
    };

    const handleSearch = () => {
        if (!searchInput || !window.google?.maps?.Geocoder) return;

        setLoading(true);
        const geocoder = new window.google.maps.Geocoder();

        geocoder.geocode({ address: searchInput }, (results, status) => {
            if (status === "OK" && results[0]) {
                const loc = results[0].geometry.location;
                setPosition({ lat: loc.lat(), lng: loc.lng() });
            } else {
                showMessage("Location not found", "error");
            }
            setShowSearchModal(false);
            setLoading(false);
        });
    };

    const onMapClick = (e) => {
        if (!isAdmin) return;
        setPosition({
            lat: e.latLng.lat(),
            lng: e.latLng.lng(),
        });
    };

    const openDirections = () => {
        if (!position) return;
        const { lat, lng } = position;
        window.open(
            `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`,
            "_blank"
        );
    };

    const getDirections = () => {
        if (!position || isAdmin || !navigator.geolocation) return;

        navigator.geolocation.getCurrentPosition((pos) => {
            const service = new window.google.maps.DirectionsService();

            service.route(
                {
                    origin: {
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                    },
                    destination: position,
                    travelMode: window.google.maps.TravelMode.DRIVING,
                },
                (result, status) => {
                    if (status === "OK") setDirections(result);
                }
            );
        });
    };

    useEffect(() => {
        getDirections();
    }, [position]);


    return (
        <LoadScript
            googleMapsApiKey={GOOGLE_MAPS_API_KEY}
            libraries={libraries}
        >
            <section className="py-16 px-6 bg-white">
                <div className="max-w-3xl mx-auto mb-8 text-center md:text-left">
                    <h2 className="text-4xl font-bold bg-gradient-to-r from-pink-700 to-rose-500 bg-clip-text text-transparent">
                        Venue Location
                    </h2>
                    <p className="text-gray-500 mt-2">
                        Set the exact location where your magical day will take place.
                    </p>
                </div>

                <div className="max-w-3xl mx-auto mb-8">
                    <div className="bg-white rounded-3xl p-6 shadow-xl border border-pink-100 flex flex-col md:flex-row gap-6 items-start md:items-center">
                        <div className="flex-1 space-y-3">
                            <div className="flex items-center gap-2 text-pink-600 font-medium uppercase tracking-wider text-xs">
                                <MapPin size={14} className="animate-pulse" />
                                <span>Selected Location</span>
                            </div>
                            <div className="min-h-[3rem]">
                                {isGeocoding ? (
                                    <div className="flex items-center gap-2 text-gray-400">
                                        <Loader size={16} className="animate-spin" />
                                        <span className="text-sm italic">Identifying address...</span>
                                    </div>
                                ) : (
                                    <h3 className="text-lg font-semibold text-gray-800 leading-tight">
                                        {selectedAddress || "Pick a location on the map"}
                                    </h3>
                                )}
                            </div>
                            <div className="flex gap-4 text-xs text-gray-500 font-mono bg-gray-50 p-2 rounded-lg w-fit">
                                <span>Lat: {position?.lat?.toFixed(6)}</span>
                                <span>Lng: {position?.lng?.toFixed(6)}</span>
                            </div>
                        </div>

                        <div className="flex flex-wrap gap-2 w-full md:w-auto mt-2 md:mt-0">
                            {isAdmin ? (
                                <>
                                    <button
                                        onClick={() => {
                                            setShowSearchModal(true);
                                            setTimeout(() => inputRef.current?.focus(), 100);
                                        }}
                                        className="flex-1 md:flex-none flex items-center justify-center gap-2 bg-pink-100 text-pink-600 px-5 py-3 rounded-2xl font-semibold hover:bg-pink-200 transition-all duration-300"
                                    >
                                        <Search size={18} />
                                        <span>Search Place</span>
                                    </button>

                                    <button
                                        onClick={handleSave}
                                        disabled={loading || !position}
                                        className="flex-1 md:flex-none flex items-center justify-center gap-2 bg-pink-600 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg shadow-pink-200 hover:bg-pink-700 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-50 disabled:translate-y-0 disabled:shadow-none"
                                    >
                                        {loading ? <Loader size={18} className="animate-spin" /> : <Save size={18} />}
                                        <span>Save Venue</span>
                                    </button>
                                </>
                            ) : (
                                <button
                                    onClick={openDirections}
                                    className="flex-1 md:flex-none flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all duration-300"
                                >
                                    <Navigation size={18} />
                                    <span>Get Directions</span>
                                </button>
                            )}
                        </div>
                    </div>
                </div>

                <div className="max-w-3xl mx-auto rounded-2xl overflow-hidden shadow border">
                    {position && (
                        <GoogleMap
                            mapContainerStyle={mapContainerStyle}
                            center={position}
                            zoom={15}
                            onClick={isAdmin ? onMapClick : undefined}
                        >
                            {!isAdmin && directions && (
                                <DirectionsRenderer directions={directions} />
                            )}

                            <Marker
                                position={position}
                                draggable={isAdmin}
                                onDragEnd={(e) =>
                                    setPosition({
                                        lat: e.latLng.lat(),
                                        lng: e.latLng.lng(),
                                    })
                                }
                            />
                        </GoogleMap>
                    )}
                </div>

                {showSearchModal && (
                    <div className="fixed inset-0 z-50 flex items-start justify-center pt-24 px-4">
                        {/* Backdrop */}
                        <div
                            className="absolute inset-0 bg-black/40 backdrop-blur-sm"
                            onClick={() => setShowSearchModal(false)}
                        />

                        {/* Modal */}
                        <div className="relative bg-white rounded-2xl shadow-xl w-full max-w-xl p-6 z-10 animate-in fade-in zoom-in">
                            {/* Header */}
                            <div className="flex items-start gap-3 mb-4">
                                <div className="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        className="h-5 w-5 text-blue-600"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            strokeWidth={2}
                                            d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <h3 className="text-base font-semibold text-gray-900">
                                        Finding the venue
                                    </h3>
                                    <p className="text-sm text-gray-600 leading-relaxed mt-1">
                                        Some venues may not appear directly in
                                        search results. If that happens, search
                                        for a nearby landmark and then adjust
                                        the marker to the exact venue location
                                        on the map.
                                    </p>
                                </div>
                            </div>

                            {/* Search */}
                            <StandaloneSearchBox
                                onLoad={(ref) => (searchBoxRef.current = ref)}
                                onPlacesChanged={onPlacesChanged}
                            >
                                <input
                                    ref={inputRef}
                                    value={searchInput}
                                    onChange={(e) =>
                                        setSearchInput(e.target.value)
                                    }
                                    onKeyDown={(e) =>
                                        e.key === "Enter" && handleSearch()
                                    }
                                    placeholder="Search address or nearby landmark"
                                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-transparent transition"
                                    autoFocus
                                />
                            </StandaloneSearchBox>

                            {/* Actions */}
                            <div className="mt-4 flex justify-end gap-2">
                                <button
                                    onClick={() => setShowSearchModal(false)}
                                    className="px-4 py-2 text-sm rounded-lg border text-gray-700 hover:bg-gray-100"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={handleSearch}
                                    className="px-4 py-2 text-sm rounded-lg bg-pink-500 text-white hover:bg-pink-600"
                                >
                                    {loading ? "Searching..." : "Search"}
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </section>
        </LoadScript>
    );
};

export default VenueLocation;

if (document.getElementById("map")) {
    ReactDOM.createRoot(document.getElementById("map")).render(
        <FlashMessageProvider>
            <VenueLocation />
        </FlashMessageProvider>
    );
}
