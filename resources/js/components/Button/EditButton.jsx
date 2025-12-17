import { Edit2Icon } from "lucide-react";

const EditButton = ({ onClick }) => (
 <button
     onClick={onClick}
     className="absolute top-4 right-4 bg-black/80 hover:bg-black text-white p-2 rounded-full shadow-md transition"
     title="Edit section"
 >

     <Edit2Icon size={16} />
 </button>
);

export default EditButton;
