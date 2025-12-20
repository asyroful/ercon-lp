import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getContacts = async () => {
  // try {
  //   const response = await axios.get(`${getUrl}/contacts`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return {
    "EPCON MULTI GUNA": [
        {
            "email": "multi.marketing@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 895-3347-64041",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        },
        {
            "email": "aftersales@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 813-1958-7894",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        }
    ],
    "EPCON MITRA GUNA": [
        {
            "email": "multi.marketing@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 895-3347-64041",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        },
        {
            "email": "aftersales@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 813-1958-7894",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        }
    ],
    "EPCON GRAHA GUNA": [
        {
            "email": "asep.rohmana@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 815-8327-181",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        },
        {
            "email": "devi@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 857-7176-0592",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        },
        {
            "email": "parta@antiquewhite-bear-495518.hostingersite.com",
            "phone": "62 813-8652-3535",
            "address": "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
        }
    ]
}
};

export const getAddress = async () => {
  // try {
  //   const response = await axios.get(`${getUrl}/address`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
    "Jalan Arjuna Selatan No. 35 Jakarta Barat 11480, Indonesia"
  ];
};

export const getContactCategories = async () => {
  // try {
  //   const response = await axios.get(`${getUrl}/contacts/categories`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
      {
          "id": 2,
          "name": "Maintenance & Support"
      },
      {
          "id": 1,
          "name": "New Project Discussion"
      }
  ]
};

export const sendContact = async (data) => {
  try {
    const response = await axios.post(`${getUrl}/contacts/send`, data);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
}
