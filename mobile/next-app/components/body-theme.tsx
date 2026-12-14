"use client";

import { useEffect } from "react";

export function BodyTheme({
  role,
  pageClass,
  hideChrome,
  mobileOnly = true,
  additionalBodyClass,
}: {
  role: "guest" | "customer" | "provider" | "admin";
  pageClass: string;
  hideChrome: boolean;
  mobileOnly?: boolean;
  additionalBodyClass?: string;
}) {
  useEffect(() => {
    document.body.className = [
      mobileOnly ? "mobile-only" : "",
      pageClass,
      hideChrome ? "" : "has-mobile-bottom-nav",
      additionalBodyClass ?? "",
    ]
      .filter(Boolean)
      .join(" ");
    document.body.dataset.role = role;
  }, [additionalBodyClass, hideChrome, mobileOnly, pageClass, role]);

  return null;
}
