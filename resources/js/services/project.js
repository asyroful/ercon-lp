import axios from "axios";
import { getUrl } from "@/utils/formatter";

export const getSummary = async () => {
    // try {
    //     const response = await axios.get(`${getUrl}/project`);
    //     return response.data.data;
    // } catch (error) {
    //     throw error.response?.data?.message || error.message;
    // }
    return {
      "summary": {
          "total_projects": 34,
          "total_clients": 43,
          "total_years": 30
      },
      "areas": {
          "jawa": {
              "total": 29,
              "latest": [
                  {
                      "id": "9rG6JQ",
                      "name": "Ernst & Young",
                      "image": null
                  },
                  {
                      "id": "prZVr9",
                      "name": "SC Johnson",
                      "image": null
                  },
                  {
                      "id": "3gBpJq",
                      "name": "Plaza Indonesia Corridor LB",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/3/images/01KCEM7H7BWKHC4H7PZSP19H0P.jpg"
                  }
              ]
          },
          "kalimantan": {
              "total": 1,
              "latest": [
                  {
                      "id": "9RlWgY",
                      "name": "Fourpoint Pontianak",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/10/images/01KCEMQWPYGRVJWGCM5MJZ2SFN.jpg"
                  }
              ]
          },
          "ntb": {
              "total": 1,
              "latest": [
                  {
                      "id": "bRAmR9",
                      "name": "Crowne Plaza - Labuan Bajo ",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/17/images/01KCETRMS43EY0PARN7FN1XG6A.jpg"
                  }
              ]
          },
          "bali": {
              "total": 2,
              "latest": [
                  {
                      "id": "wgjOR3",
                      "name": "Apple Academy",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/27/images/01KCEVABWCP6PYPTE10DBFWM01.png"
                  },
                  {
                      "id": "lRm0gN",
                      "name": "Telepeformance Bali",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/13/images/01KCEMZQ17QSD55D833S3G63H3.jpg"
                  }
              ]
          },
          "sumatra": {
              "total": 1,
              "latest": [
                  {
                      "id": "ErN8R7",
                      "name": "Testing Project",
                      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/tmp/images/01KCN2QSB4M3N6PDASZMK8ZQ5N.jpg"
                  }
              ]
          }
      },
      "featured": [
          {
              "id": "jRb9gv",
              "name": "Living World Grand Wisata",
              "scale": "5409 Points",
              "summary": "BAS manages HVAC, CO₂, fans, water level, genset, and electrical monitoring for efficient mall operations.",
              "location": "Bekasi, Jawa Barat",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/12/images/01KCEMW9341CR4MVKSQ2EQ387F.jpg"
          },
          {
              "id": "LrXMgm",
              "name": "Merck Sharp & Dohme (MSD)",
              "scale": "1.750 m2",
              "summary": "Our scope of work includes supplying and installing ACMV systems, electrical installations, and fire protection works.",
              "location": "Menara Astra lv. 17",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/24/images/01KCEV2AP1VY4GJ9Z107FCFQJ9.jpg"
          },
          {
              "id": "9romRz",
              "name": "ByteDance",
              "scale": "12.987 m2",
              "summary": "Our scope of work includes supplying and installing complete Electrical, Mechanical, Plumbing, and Fire Protection systems.",
              "location": "MSIG Tower, Jakarta",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/25/images/01KCEV589XXJ7TD9AX92DW0E3R.jpg"
          },
          {
              "id": "QRMPgX",
              "name": "Hermès Plaza Indonesia",
              "scale": "729 m2",
              "summary": "Our scope of work includes ACMV, electrical, UPS, and access control systems.",
              "location": "Plaza Indonesia lv. 1",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/33/images/01KCEVFTS9C8S2H1AQXXJTNP4G.jpg"
          },
          {
              "id": "2Rq7rE",
              "name": "Menara Syariah PIK II",
              "scale": "21 Floors",
              "summary": "HVAC BAS integrated with pumps, electrical panels, and lighting for energy efficiency and centralized control.",
              "location": "Tanggerang, Banten",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/9/images/01KCEMNS3Q0XTM8385AFZH02Z0.jpg"
          },
          {
              "id": "BgDxgO",
              "name": "Biomedical Campus",
              "scale": "998 Point",
              "summary": "BAS integrated with e-Magic to monitor 40 AHUs, power, temperature, humidity and plumbing—improving building efficiency, comfort, and operational reliability.",
              "location": "Tanggerang, Banten",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/5/images/01KCEMBK02H29XXAZ10BMZ62E5.jpg"
          },
          {
              "id": "DR4nrn",
              "name": "Tzu Chi Hospital",
              "scale": "576 Rooms",
              "summary": "BAS HVAC with isolation room control to meet modern hospital safety and health standards.",
              "location": "Tanggerang Banten",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/18/images/01KCETTN5K3KV4YZE8YNMC09AY.jpg"
          }
      ]
    }
};

export const getOngoingProjects = async () => {
    // try {
    //     const response = await axios.get(`${getUrl}/project/ongoing`);
    //     return response.data.data;
    // } catch (error) {
    //     throw error.response?.data?.message || error.message;
    // }
    return [
      {
          "id": "9rG6JQ",
          "name": "Ernst & Young",
          "scale": "15218",
          "summary": null,
          "location": "BEJ Tower 1&2, Jakarta",
          "image": null
      },
      {
          "id": "prZVr9",
          "name": "SC Johnson",
          "scale": "800",
          "summary": null,
          "location": "Trinity Tower lv. 38, Jakarta",
          "image": null
      },
      {
          "id": "3gBpJq",
          "name": "Plaza Indonesia Corridor LB",
          "scale": "5131",
          "summary": "We are responsible for the electrical, mechanical, plumbing, and fire-fighting works for the renovation of the LB-floor corridor area at Plaza Indonesia. Our scope includes the supply and installation of distribution boards, cabling systems, lighting fixtures, grilles, chilled-water piping, and sprinkler piping, delivered with full testing and commissioning.",
          "location": "Plaza Indonesia LB Floor, Jakarta",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/3/images/01KCEM7H7BWKHC4H7PZSP19H0P.jpg"
      },
      {
          "id": "Vg9OJv",
          "name": "Stasiun Jatake",
          "scale": "145 Spakers",
          "summary": "Alarm, announcement, and BGM system for public communication and transit facility safety.",
          "location": "Tanggerang, Banten",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/16/images/01KCETPJMCD3R6DFT4Z1HXR7GP.jpg"
      },
      {
          "id": "Eg6zgd",
          "name": "Elevee",
          "scale": "534 Rooms",
          "summary": "BAS, lighting control, power monitoring, access control, lift integration & video phone for a smart residential environment.",
          "location": "Tanggerang Selatan, Banten",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/7/images/01KCEMHZ63P403XT0CWRHGR0EC.jpg"
      }
    ]
};

export const getProjectFilters = async () => {
  try {
    const response = await axios.get(`${getUrl}/project/filters`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProjectLists = async (filters) => {
  try {
    const response = await axios.post(`${getUrl}/project/lists`, filters);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProjectDetail = async (id) => {
  try {
    const response = await axios.get(`${getUrl}/project/${id}`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

