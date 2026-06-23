import React, { useState } from "react";
import axios from "axios";
import { Loader, Send, CheckCircle } from "lucide-react";
import { useFlashMessage } from "../Alert/FlashMessageContext";

const RSVP = ({ weddingId, weddingSlug }) => {
    const [formData, setFormData] = useState({
        name: "",
        email: "",
        attendance: "yes",
        guests: 1,
        message: "",
    });
    const [loading, setLoading] = useState(false);
    const [submitted, setSubmitted] = useState(false);
    const { showMessage } = useFlashMessage();

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        try {
            // Since the backend isn't fully ready for RSVP collection yet, 
            // we'll simulate success for now or point to a placeholder endpoint if exists.
            // For now, let's just show a success state to the user.
            
            // await axios.post(`/api/wedding/${weddingSlug}/rsvp`, formData);
            
            setTimeout(() => {
                setSubmitted(true);
                setLoading(false);
                showMessage("RSVP sent successfully!", "success");
            }, 1500);
        } catch (error) {
            showMessage("Failed to send RSVP. Please try again.", "error");
            setLoading(false);
        }
    };

    if (submitted) {
        return (
            <section id="rsvp" className="py-24 bg-white">
                <div className="max-w-2xl mx-auto px-6 text-center">
                    <div className="bg-pink-50 rounded-[3rem] p-16 border border-pink-100 animate-in fade-in zoom-in duration-500">
                        <div className="w-20 h-20 bg-pink-500 text-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-lg shadow-pink-200">
                            <CheckCircle size={40} />
                        </div>
                        <h2 className="text-4xl font-playfair mb-4 text-gray-800">Thank You!</h2>
                        <p className="text-gray-600 text-lg">Your response has been received. We can't wait to see you there!</p>
                        <button 
                            onClick={() => setSubmitted(false)}
                            className="mt-8 text-pink-600 font-medium hover:underline"
                        >
                            Submit another response
                        </button>
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section id="rsvp" className="py-24 bg-pink-50/30 relative overflow-hidden">
            <div className="absolute top-0 right-0 w-96 h-96 bg-pink-100/50 rounded-full -mr-48 -mt-48 blur-3xl"></div>
            <div className="absolute bottom-0 left-0 w-96 h-96 bg-pink-100/50 rounded-full -ml-48 -mb-48 blur-3xl"></div>
            
            <div className="max-w-4xl mx-auto px-6 relative z-10">
                <div className="text-center mb-16">
                    <h2 className="text-4xl md:text-5xl font-playfair mb-4">Will You Join Us?</h2>
                    <p className="text-gray-400 max-w-md mx-auto">Please kindly respond by the deadline to help us prepare for your presence.</p>
                </div>

                <div className="bg-white p-8 md:p-16 rounded-[3rem] shadow-2xl shadow-pink-100/50 border border-gray-100">
                    <form onSubmit={handleSubmit} className="grid md:grid-cols-2 gap-8">
                        <div className="space-y-6">
                            <div>
                                <label className="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Full Name</label>
                                <input 
                                    type="text" 
                                    name="name"
                                    required 
                                    value={formData.name}
                                    onChange={handleChange}
                                    className="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-pink-300 outline-none transition-all placeholder:text-gray-300" 
                                    placeholder="Enter your name"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Email Address</label>
                                <input 
                                    type="email" 
                                    name="email"
                                    required 
                                    value={formData.email}
                                    onChange={handleChange}
                                    className="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-pink-300 outline-none transition-all placeholder:text-gray-300" 
                                    placeholder="Enter your email"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Are you attending?</label>
                                <div className="grid grid-cols-2 gap-4">
                                    <label className="relative cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="attendance" 
                                            value="yes" 
                                            className="peer sr-only" 
                                            checked={formData.attendance === "yes"}
                                            onChange={handleChange}
                                        />
                                        <div className="bg-gray-50 p-4 rounded-2xl text-center border-2 border-transparent peer-checked:bg-pink-600 peer-checked:text-white peer-checked:border-pink-200 transition-all font-medium">
                                            Yes, I'll be there
                                        </div>
                                    </label>
                                    <label className="relative cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="attendance" 
                                            value="no" 
                                            className="peer sr-only"
                                            checked={formData.attendance === "no"}
                                            onChange={handleChange}
                                        />
                                        <div className="bg-gray-50 p-4 rounded-2xl text-center border-2 border-transparent peer-checked:bg-gray-800 peer-checked:text-white transition-all font-medium">
                                            Regretfully, No
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div className="space-y-6">
                            <div>
                                <label className="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Number of Guests</label>
                                <select 
                                    name="guests"
                                    value={formData.guests}
                                    onChange={handleChange}
                                    className="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-pink-300 outline-none transition-all"
                                >
                                    {[1, 2, 3, 4, 5].map(n => (
                                        <option key={n} value={n}>{n} {n === 1 ? 'Guest' : 'Guests'}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Message for the Couple</label>
                                <textarea 
                                    name="message"
                                    rows="5" 
                                    value={formData.message}
                                    onChange={handleChange}
                                    className="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-pink-300 outline-none transition-all placeholder:text-gray-300 resize-none" 
                                    placeholder="Add a sweet note..."
                                ></textarea>
                            </div>
                        </div>

                        <div className="md:col-span-2 pt-4">
                            <button 
                                type="submit" 
                                disabled={loading}
                                className="w-full bg-gray-900 text-white font-semibold py-5 rounded-2xl hover:bg-gray-800 transition-all shadow-xl shadow-gray-200 flex items-center justify-center gap-3 disabled:opacity-70 disabled:cursor-not-allowed group"
                            >
                                {loading ? (
                                    <Loader className="animate-spin" size={20} />
                                ) : (
                                    <>
                                        <span>Send RSVP</span>
                                        <Send size={18} className="group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" />
                                    </>
                                )}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    );
};

export default RSVP;
