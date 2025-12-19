import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getAboutUs = async () => {
  try {
    const response = await axios.get(`${getUrl}/about-us`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getClients = async (companySlug) => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us/clients`, {
  //     params: { company: companySlug }
  //   });
  //
  //   return response.data.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4D34PPC4216Q07352BHCQ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4F602Y9V6GTV3NV3PRQ66.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4FQ4GGZNPEG8N832FC4YX.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4G4PM8KZ1D4WP81VJZ0R8.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4GJZ8H68D2CMTDTY31GEB.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4HN53VK0VR0XFZXQ8G0GG.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4J971TE28KXP36ZMHCNVW.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4JRXD9N68VYBTECR5VARC.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4M292WRG4E0SBY3RQ149R.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4ME637BNRPQGY1VZMGVT4.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4NHKCYYYXZDRJ1SXE2WXX.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4P958HP03Q8M5NV2MTGZZ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4PR7WMKP1M8TMNPXW8KWJ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4QBGPWR1C2KMDCAZ13N7A.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4R9H8A68J53RGKAXT09X1.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4RY2HCDMGG70KN7D8ZB22.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4SGK18Z55Y7VANJJW6MVH.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4TMWS9JBVMG4H06X2DJ8T.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4V6FGAWWV944QW85E81WC.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4WJ3M9252MKKSCWDKW0HY.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4X49DQA1HRBFEK3495QY2.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4XJ1DPVF8BWW5C94WYRVB.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4Y8BE7DJWPYTVMHHFF8RZ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KCES7Q77GVE08MDNE4YPK179.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5064VBBF5ZB72A6JRZFMM.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC50QPWXSAKKY3R3AM0W4Z2.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC51M3N5K0R5JJDBN3X7P8P.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC520T7WZ5FP7XQNYZ12R8P.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC52ET0E690572BB3K37VWD.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC539ER85GWD41QM3083EQ1.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC53TGXQZWS7MJDQ32E2YP0.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC54QPFM9965EZZZ6JERXAB.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC558YMGBTADE06WZGXDETE.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC562X0PEETJRPGEFM754NJ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC56HJSJTPAY9VB1RQK5T9Q.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC56ZXGT8XX9D2240KVR4XQ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC57MNVZNPAHNNRHS3R9PPW.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC585H17AVY8VA6BM4WRTJT.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC58WYAPNJPK16PREQD0WDM.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC59E8RF495VGN55RAYFN2T.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5A56Q3XFQYY16MZQP2ZCS.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5ANX51Q1CS3N3MQE4GFWH.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5BE5XJ6HJS7GK73R1KF22.webp"
  ];
};

export const getPartners = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/partners`, {
      params: { company: companySlug }
    });

    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getAchievements = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/achievements`, {
      params: { company: companySlug }
    });

    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getDocumentaries = async (tab, page) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/documentaries`, {
      params: { tab, page }
    });

    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
