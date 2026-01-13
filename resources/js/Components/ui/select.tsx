import React, {
  createContext,
  useContext,
  useState,
  ReactNode,
} from "react";

/* ----------------------------------
   Context
---------------------------------- */

type SelectContextType = {
  value: string | null;
  setValue: (value: string) => void;
  open: boolean;
  setOpen: (open: boolean) => void;
};

const SelectContext = createContext<SelectContextType | null>(null);

const useSelect = () => {
  const context = useContext(SelectContext);
  if (!context) {
    throw new Error("Select components must be used within <Select>");
  }
  return context;
};

/* ----------------------------------
   Select (Root)
---------------------------------- */

export function Select({
  children,
  defaultValue = null,
}: {
  children: ReactNode;
  defaultValue?: string | null;
}) {
  const [value, setValue] = useState<string | null>(defaultValue);
  const [open, setOpen] = useState(false);

  return (
    <SelectContext.Provider value={{ value, setValue, open, setOpen }}>
      <div className="relative">{children}</div>
    </SelectContext.Provider>
  );
}

/* ----------------------------------
   SelectTrigger
---------------------------------- */

export function SelectTrigger({
  children,
}: {
  children: ReactNode;
}) {
  const { open, setOpen } = useSelect();

  return (
    <button
      type="button"
      onClick={() => setOpen(!open)}
      className="flex w-full items-center justify-between rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
    >
      {children}
      <span className="ml-2 text-gray-500">▾</span>
    </button>
  );
}

/* ----------------------------------
   SelectValue
---------------------------------- */

export function SelectValue({
  placeholder,
}: {
  placeholder?: string;
}) {
  const { value } = useSelect();

  return (
    <span className={value ? "text-gray-900" : "text-gray-400"}>
      {value ?? placeholder}
    </span>
  );
}

/* ----------------------------------
   SelectContent
---------------------------------- */

export function SelectContent({
  children,
}: {
  children: ReactNode;
}) {
  const { open } = useSelect();

  if (!open) return null;

  return (
    <div className="absolute z-50 mt-1 w-full rounded-md border border-gray-200 bg-white shadow-lg">
      {children}
    </div>
  );
}

/* ----------------------------------
   SelectItem
---------------------------------- */

export function SelectItem({
  value,
  children,
}: {
  value: string;
  children: ReactNode;
}) {
  const { setValue, setOpen } = useSelect();

  return (
    <div
      onClick={() => {
        setValue(value);
        setOpen(false);
      }}
      className="cursor-pointer px-3 py-2 text-sm hover:bg-gray-100"
    >
      {children}
    </div>
  );
}
