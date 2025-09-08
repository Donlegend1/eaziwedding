import React from "react";
import ReactDOM from "react-dom/client";
import { useState } from "react";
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
import WeddingFooter from "../couples/WeddingFooter";

const Wedding = () => {
    const [weddingDetails, setWeddingDetails] = useState({});
    const [weddingColors, setWeddingColors] = useState({});
    const [weddingGallery, setWeddingGallery] = useState({});
    const [weddingDate, setWeddingDate] = useState("2025-09-18T15:00:00");
    const events = [
        {
            time: "10:00 AM",
            title: "Guests Arrival",
            desc: "Welcoming loved ones to the venue 💕",
        },
        {
            time: "10:30 AM",
            title: "Bridal Procession",
            desc: "The bride gracefully walks down the aisle 💒",
        },
        {
            time: "11:00 AM",
            title: "Exchange of Vows",
            desc: "Heartfelt promises and ring exchange 💍",
        },
        {
            time: "12:00 PM",
            title: "Reception",
            desc: "Music, dancing, and delicious food 🍽️",
        },
        {
            time: "3:00 PM",
            title: "Cake Cutting & Toasts",
            desc: "Sweet moments and loving words 🎂🥂",
        },
        {
            time: "4:00 PM",
            title: "First Dance",
            desc: "Our first dance as forever partners 💃🕺",
        },
        {
            time: "5:00 PM",
            title: "Party Time!",
            desc: "Let the celebration begin! 🎉",
        },
    ];

    return (
        <div>
            <WeddingBanner />
            <WeddingCountdown weddingDate={weddingDate} />
            <WeddingCard />
            <CoupleSection />
            <Gallery />
            <EventsTimeline events={events} />
            <VenueLocation />
            <WeddingFooter />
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
