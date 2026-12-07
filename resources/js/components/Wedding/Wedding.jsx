import React from "react";
import ReactDOM from "react-dom/client";
import { useState, useEffect } from "react";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";
import WeddingBanner from "../couples/WeddingBanner";
import Gallery from "../couples/Gallery";
import WeddingCountdown from "../couples/WeddingCountdown";
import WeddingCard from "../couples/WeddingCard";
import EventsTimeline from "../couples/EventsTimeline";
import VenueLocation from "../couples/VenueLocation";
import CoupleSection from "../couples/CoupleSection";
import RSVP from "../couples/RSVP";
import WeddingFooter from "../couples/WeddingFooter";
import WeddingTimeline from "../reuse/WeddingTimeline";
import FloatingWhatsAppButton from "../Button/FloatingWhatsAppButton";
import { Button, Drawer } from "@mui/material";

const Wedding = () => {
    const [weddingDetails, setWeddingDetails] = useState({});
    const [weddingColors, setWeddingColors] = useState({});
    const [weddingGallery, setWeddingGallery] = useState({});
    const [weddingDate, setWeddingDate] = useState("2025-09-18T15:00:00");
    const [weddingEvents, setWeddingEvents] =useState([])

      const lastSegment = window.location.pathname
        .split("/")
        .filter((segment) => segment !== "")
        .pop();

    const getWeddingData = async (slug) => {
        try {
            const response = await fetch(`/api/wedding/${slug}`);
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            const data = await response.json();
            console.log("Fetched wedding data:", data);
            setWeddingDetails(data);
            setWeddingColors(data.weddingColor || data.wedding_color || {});
            setWeddingGallery(data.gallery || {});
            setWeddingDate(data.wedding_date || "2025-09-18T15:00:00");
            setWeddingEvents(data.events || []);
        } catch (error) {
            console.error("Error fetching wedding data:", error);
        }
    };

   useEffect(() => {
        if (lastSegment) {
            getWeddingData(lastSegment);
        }
   }, [lastSegment]);
    
   const images = [
    { src: "/images/wedding1.jpg", alt: "Photo 1" },
    { src: "/images/wedding2.jpg", alt: "Photo 2" },
    { src: "/images/wedding3.jpg", alt: "Photo 3" },
    // ...
  ];

    return (
        <div className="wedding-page-container">
            <WeddingBanner wedding={weddingDetails} />
            <WeddingCountdown weddingDate={weddingDate} />
            <CoupleSection />
            {weddingDetails?.plan === "premium" && (
                <>
                    <WeddingTimeline coverPhoto={weddingDetails?.cover_photo} />
                    <Gallery />
                </>
            )}
            <EventsTimeline
                events={weddingEvents}
                coverPhoto={weddingDetails?.cover_photo}
                wedding={weddingDetails}
            />
            <WeddingCard wedding={weddingDetails} />
            {weddingDetails?.plan === "premium" && <VenueLocation />}
            <RSVP weddingId={weddingDetails?.id} weddingSlug={lastSegment} />
            {weddingDetails?.whatsapp_phone ? (
                <FloatingWhatsAppButton phone={weddingDetails.whatsapp_phone} />
            ) : null}
            <WeddingFooter wedding={weddingDetails} />
        </div>
    );
};

export default Wedding;

if (document.getElementById("wedding")) {
    const Index = ReactDOM.createRoot(document.getElementById("wedding"));
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <Wedding />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}
