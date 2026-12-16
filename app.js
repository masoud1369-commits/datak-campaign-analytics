"use strict";

const digits = new Intl.NumberFormat("fa-IR");
const number = value => digits.format(value);
const get = id => document.getElementById(id);

const campaigns = {
    current: { id: 72, name: "جشنوارهٔ سرویس خانگی", first: 15, counts: [21,39,48,33,41,56,38,49,67,51,88,63,79,56] },
    previous: { id: 45, name: "دعوت از دوستان", first: 1, counts: [10,18,29,15,31,25,33,36,32,48,30,18,43,52] }
};
let selection = "current";
function dailyRows() {
    const campaign = campaigns[selection];
    return campaign.counts.map((count, index) => ({
        day: campaign.first + index,
        count,
        visitors: Array.from({length:count}, (_, visit) => (index * 31 + visit * 3) % 233)
    })).slice(-Number(get("range").value));
}
function render() {
    const rows = dailyRows();
    const page = campaigns[selection];
    const sum = rows.reduce((total, row) => total + row.count, 0);
    const peak = Math.max(...rows.map(row => row.count));
    for (const key of Object.keys(campaigns)) get(key).setAttribute("aria-pressed", selection === key);
    get("campaign").textContent = page.name;
    get("page").textContent = "شناسهٔ صفحه: " + number(page.id);
    get("period").textContent = number(rows[0].day) + " تا " + number(rows.at(-1).day) + " آذر";
    get("total").textContent = number(sum);
    get("unique").textContent = number(new Set(rows.flatMap(row => row.visitors)).size);
    get("mean").textContent = number(Math.round(sum / rows.length));
    get("peak").textContent = "اوج بازدید: " + number(peak);
    get("chart").replaceChildren();
    for (const row of rows) {
        const bar = document.createElement("div");
        bar.className = row.count === peak ? "bar best" : "bar";
        bar.setAttribute("role","listitem");
        bar.setAttribute("aria-label", number(row.day) + " آذر، " + number(row.count) + " بازدید");
        bar.style.height = 25 + 73 * row.count / peak + "%";
        bar.innerHTML = number(row.count) + "<div></div><small>" + number(row.day) + "</small>";
        get("chart").append(bar);
    }
}
for (const key of Object.keys(campaigns)) {
    get(key).onclick = () => { selection = key; render(); };
}
get("range").onchange = render;
get("export").onclick = () => {
    const page = campaigns[selection];
    const rows = dailyRows().map(row => [page.id, row.day, row.count].join(","));
    const csv = ["page_id,azar_day,visits", ...rows].join("\r\n");
    const link = document.createElement("a");
    link.href = URL.createObjectURL(new Blob([csv], {type:"text/csv;charset=utf-8"}));
    link.download = "campaign-" + page.id + ".csv";
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
};
render();
