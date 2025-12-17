import React, { useState, useEffect, useCallback } from "react";
import { GoogleMap, Marker, useJsApiLoader } from "@react-google-maps/api";

/**
 * MapPicker (Google Maps version)
 * Props:
 * - value: {lat, lng} (optional, for controlled usage)
 * - onSelect: function(latlng) (required)
 * - initialPosition: {lat, lng} (optional, fallback for initial marker)
 */
const containerStyle = {
    width: "100%",
    height: "320px",
};

const defaultCenter = { lat: 9.082, lng: 8.6753 }; // Nigeria

const MapPicker = ({ value, onSelect, initialPosition }) => {
    const [position, setPosition] = useState(initialPosition || null);

    // Load Google Maps JS API
    const { isLoaded, loadError } = useJsApiLoader({
        googleMapsApiKey:
            "AIzaSyB41DRUbKWJHPxaFjMAwdrzWzbVKartNGg",
    });

    useEffect(() => {
        if (
            value &&
            (value.lat !== position?.lat || value.lng !== position?.lng)
        ) {
            setPosition(value);
        }
    }, [value]);

    const handleMapClick = useCallback(
        (e) => {
            const lat = e.latLng.lat();
            const lng = e.latLng.lng();
            const newPos = { lat, lng };
            setPosition(newPos);
            if (onSelect) onSelect(newPos);
        },
        [onSelect]
    );

    const handleMarkerDragEnd = useCallback(
        (e) => {
            const lat = e.latLng.lat();
            const lng = e.latLng.lng();
            const newPos = { lat, lng };
            setPosition(newPos);
            if (onSelect) onSelect(newPos);
        },
        [onSelect]
    );

    const mapCenter = position || defaultCenter;

    if (loadError) {
        return <div className="text-red-500">Error loading Google Maps</div>;
    }

    return (
        <div className="w-full h-80">
            <div className="mb-2 text-xs text-gray-500">
                Click the map to select a location. Drag the marker to adjust.
            </div>
            {isLoaded ? (
                <GoogleMap
                    mapContainerStyle={containerStyle}
                    center={mapCenter}
                    zoom={position ? 12 : 6}
                    onClick={handleMapClick}
                >
                    {position && (
                        <Marker
                            position={position}
                            draggable={true}
                            onDragEnd={handleMarkerDragEnd}
                        />
                    )}
                </GoogleMap>
            ) : (
                <div className="text-center py-10">Loading map...</div>
            )}
            {position && (
                <p className="mt-2 text-sm text-gray-600">
                    📍 Selected Location: {position.lat.toFixed(5)},{" "}
                    {position.lng.toFixed(5)}
                </p>
            )}
        </div>
    );
};

export default MapPicker;
