import Link from "next/link";

export function Nav() {
  return (
    <header className="border-b border-zinc-200 dark:border-zinc-800 bg-white/80 dark:bg-zinc-950/80 backdrop-blur sticky top-0 z-10">
      <nav className="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <Link href="/" className="font-semibold text-lg tracking-tight">
          JDM Cars
        </Link>
        <div className="flex items-center gap-6 text-sm">
          <Link href="/inventory" className="hover:text-amber-600 transition">
            Inventory
          </Link>
          <a
            href="http://localhost:8000/admin"
            className="hover:text-amber-600 transition"
            target="_blank"
            rel="noreferrer"
          >
            Admin
          </a>
        </div>
      </nav>
    </header>
  );
}

export function Footer() {
  return (
    <footer className="border-t border-zinc-200 dark:border-zinc-800 mt-auto">
      <div className="max-w-6xl mx-auto px-6 py-8 text-sm text-zinc-500 flex justify-between flex-wrap gap-2">
        <span>© {new Date().getFullYear()} JDM Cars Export Co.</span>
        <span>Quality Japanese vehicles, exported worldwide.</span>
      </div>
    </footer>
  );
}
