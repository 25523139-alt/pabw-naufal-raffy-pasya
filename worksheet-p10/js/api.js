const API_URL = "https://jsonplaceholder.typicode.com/posts?userId=1";

// Data layer: make the request, check its status, and return parsed records.
export async function getPosts() {
  try {
    const response = await fetch(API_URL);
    console.log("status", response.status, "ok", response.ok);

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const posts = await response.json();
    if (!Array.isArray(posts)) {
      throw new Error("Format data API bukan array.");
    }

    return posts;
  } catch (error) {
    const message = error instanceof Error ? error.message : String(error);
    throw new Error(`Gagal mengambil feed: ${message}`);
  }
}