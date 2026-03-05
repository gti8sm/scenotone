(() => {
  function normalizeText(s) {
    return (s || "")
      .toString()
      .toLowerCase()
      .normalize("NFD")
      .replace(/\p{Diacritic}/gu, "")
      .replace(/[^a-z0-9\s]/g, " ")
      .replace(/\s+/g, " ")
      .trim();
  }

  function levenshtein(a, b) {
    const s = normalizeText(a);
    const t = normalizeText(b);

    if (s === t) return 0;
    if (!s) return t.length;
    if (!t) return s.length;

    const m = s.length;
    const n = t.length;

    const dp = new Array(n + 1);
    for (let j = 0; j <= n; j++) dp[j] = j;

    for (let i = 1; i <= m; i++) {
      let prev = dp[0];
      dp[0] = i;
      for (let j = 1; j <= n; j++) {
        const tmp = dp[j];
        const cost = s[i - 1] === t[j - 1] ? 0 : 1;
        dp[j] = Math.min(
          dp[j] + 1,
          dp[j - 1] + 1,
          prev + cost
        );
        prev = tmp;
      }
    }

    return dp[n];
  }

  function similarity(a, b) {
    const s = normalizeText(a);
    const t = normalizeText(b);
    const maxLen = Math.max(s.length, t.length);
    if (maxLen === 0) return 1;
    const dist = levenshtein(s, t);
    return (maxLen - dist) / maxLen;
  }

  function formatPercent(x) {
    const pct = Math.round(x * 100);
    return pct + "%";
  }

  function bindLine(stat) {
    const textarea = stat.querySelector("textarea[data-expected]");
    const btn = stat.querySelector("[data-validate]");
    const result = stat.querySelector("[data-result]");
    if (!textarea || !btn || !result) return;

    const validate = () => {
      const expected = textarea.getAttribute("data-expected") || "";
      const actual = textarea.value || "";
      const score = similarity(actual, expected);
      const ok = score >= 0.8;
      result.textContent = (ok ? "OK" : "À revoir") + " — " + formatPercent(score);
      result.style.color = ok ? "#16a34a" : "#b91c1c";
    };

    btn.addEventListener("click", validate);
  }

  document.querySelectorAll("[data-line]").forEach(bindLine);
})();
