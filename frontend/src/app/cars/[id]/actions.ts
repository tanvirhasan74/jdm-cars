"use server";

import { API_URL } from "@/lib/api";

export async function submitInquiry(
  carId: number,
  formData: FormData,
): Promise<{ ok: boolean; message: string }> {
  const payload = {
    car_id: carId,
    guest_name: String(formData.get("guest_name") ?? ""),
    guest_email: String(formData.get("guest_email") ?? ""),
    guest_phone: String(formData.get("guest_phone") ?? ""),
    guest_country: String(formData.get("guest_country") ?? ""),
    message: String(formData.get("message") ?? ""),
  };

  try {
    const res = await fetch(`${API_URL}/api/inquiries`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(payload),
    });

    if (res.ok) {
      const data = await res.json();
      return { ok: true, message: data.message ?? "Inquiry sent." };
    }

    if (res.status === 422) {
      const data = await res.json();
      const first = Object.values(data.errors ?? {})[0] as string[] | undefined;
      return { ok: false, message: first?.[0] ?? "Please check the form." };
    }

    return { ok: false, message: `Request failed (${res.status}).` };
  } catch (e) {
    const msg = e instanceof Error ? e.message : "Network error";
    return { ok: false, message: msg };
  }
}
